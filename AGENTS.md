# AI Agent Instructions — boodoo-starter-wordpress

- **Framework**: Boodoo Framework (`boodoo`) + WordPress Classic PHP Theme.
- **Docs**: https://boodooframework.com/llms.txt
- **Rules**:
  - Always include `id` or `name` on `<input>`, `<select>`, and `<textarea>` elements.
  - Wrap all text in semantic elements (`<p>`, `<span>`, `<h1>`–`<h6>`, `<label>`).
  - Escape all dynamic WordPress output (`esc_html()`, `esc_url()`, `esc_attr()`).

- **Icons**: Always use `haticons` (`<i class="hi-..." aria-hidden="true"></i>`, https://www.npmjs.com/package/haticons) instead of inline `<svg>` or other icon libraries.
