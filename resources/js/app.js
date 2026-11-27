import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import { Markdown, MarkdownManager } from "@tiptap/markdown";
import Link, { isAllowedUri } from "@tiptap/extension-link";

const extensions = [
    StarterKit.configure({ link: false }),
    Markdown,
    Link.configure({ openOnClick: false, autolink: true }),
];
const markdown = new MarkdownManager({ extensions });
const supportedTokens = new Set([
    "space", "paragraph", "text", "heading", "strong", "em", "list",
    "list_item", "blockquote", "code", "codespan", "br", "link", "escape",
]);

export function canEditMarkdown(value) {
    const hasUnsupportedToken = (tokens) => tokens.some((token) =>
        !supportedTokens.has(token.type)
        || token.task === true
        || (token.type === "link" && !isAllowedUri(token.href, []))
        || (token.tokens && hasUnsupportedToken(token.tokens))
        || (token.items && hasUnsupportedToken(token.items))
    );

    return !hasUnsupportedToken(markdown.instance.lexer(value));
}

function mountEditor(root) {
    const source = root.querySelector("[data-mdv-source]");
    const rich = root.querySelector("[data-mdv-rich]");
    const toolbar = root.querySelector("[data-mdv-toolbar]");
    const tools = root.querySelector("[data-mdv-tools]");
    const modeButton = root.querySelector("[data-mdv-mode]");
    const warning = root.querySelector("[data-mdv-warning]");
    let editor = null;
    let mode = "markdown";

    function setMode(nextMode) {
        mode = nextMode;
        rich.hidden = nextMode !== "wysiwyg";
        source.hidden = nextMode !== "markdown";
        tools.hidden = nextMode !== "wysiwyg";
        modeButton.textContent = root.dataset[nextMode === "wysiwyg" ? "markdownLabel" : "wysiwygLabel"];
        modeButton.setAttribute("aria-label", root.dataset[nextMode === "wysiwyg" ? "switchToMarkdown" : "switchToWysiwyg"]);
    }

    function showWarning() {
        warning.textContent = root.dataset.unsupported;
        warning.hidden = false;
        setMode("markdown");
    }

    function updateButtons() {
        for (const button of tools.querySelectorAll("[data-mdv-command]")) {
            const command = button.dataset.mdvCommand;
            const active = command === "heading"
                ? editor.isActive("heading", { level: Number(button.dataset.mdvLevel) })
                : editor.isActive(command);
            button.setAttribute("aria-pressed", String(active));
        }
    }

    function createEditor(value) {
        editor = new Editor({
            element: rich,
            extensions,
            content: value,
            contentType: "markdown",
            onUpdate: () => {
                source.value = editor.getMarkdown();
                source.dispatchEvent(new Event("input", { bubbles: true }));
                updateButtons();
            },
            onSelectionUpdate: updateButtons,
        });
        updateButtons();
        warning.hidden = true;
        setMode("wysiwyg");
    }

    toolbar.hidden = false;
    if (!canEditMarkdown(source.value)) {
        showWarning();
    } else {
        createEditor(source.value);
    }

    modeButton.addEventListener("click", () => {
        if (mode === "wysiwyg") {
            editor.destroy();
            editor = null;
            setMode("markdown");
            source.focus();
            return;
        }

        if (!canEditMarkdown(source.value)) {
            showWarning();
            return;
        }

        createEditor(source.value);
        editor.commands.focus();
    });

    source.addEventListener("invalid", () => setMode("markdown"));

    tools.addEventListener("mousedown", (event) => {
        if (event.target.closest("button")) event.preventDefault();
    });

    tools.addEventListener("click", (event) => {
        const button = event.target.closest("[data-mdv-command]");
        if (!button || !editor) return;

        const chain = editor.chain().focus();
        switch (button.dataset.mdvCommand) {
            case "heading": chain.toggleHeading({ level: Number(button.dataset.mdvLevel) }).run(); break;
            case "bold": chain.toggleBold().run(); break;
            case "italic": chain.toggleItalic().run(); break;
            case "bulletList": chain.toggleBulletList().run(); break;
            case "orderedList": chain.toggleOrderedList().run(); break;
            case "blockquote": chain.toggleBlockquote().run(); break;
            case "codeBlock": chain.toggleCodeBlock().run(); break;
            case "link": {
                const url = window.prompt(root.dataset.linkPrompt, editor.getAttributes("link").href ?? "");
                if (url === null) break;
                if (url === "") chain.extendMarkRange("link").unsetLink().run();
                else chain.extendMarkRange("link").setLink({ href: url }).run();
                break;
            }
        }
        updateButtons();
    });
}

if (typeof document !== "undefined") {
    document.querySelectorAll("[data-mdviewedit]").forEach(mountEditor);
}
