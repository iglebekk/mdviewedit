import assert from "node:assert/strict";
import test from "node:test";
import { canEditMarkdown } from "../resources/js/app.js";

test("ordinary Markdown can use the visual editor", () => {
    for (const value of [
        "# Title\n\n**Bold** and _italic_",
        "* First\n* Second",
        "```text\nA | B\n---|---\n```",
        "[Safe](https://example.com)",
    ]) {
        assert.equal(canEditMarkdown(value), true, value);
    }
});

test("Markdown that the visual editor cannot preserve stays in source mode", () => {
    for (const value of [
        "A | B\n---|---\n1 | 2",
        "| A | B |\n|---|---|\n| 1 | 2 |",
        "![image](https://example.com/a.png)",
        "- [x] Task",
        "<u>underlined</u>",
        "[Unsafe](javascript:alert(1))",
    ]) {
        assert.equal(canEditMarkdown(value), false, value);
    }
});
