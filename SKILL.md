---
name: wordpress-plugin-builder
description: Develop, debug, review, and prepare releases for general-purpose WordPress plugins, including PHP, blocks, REST/AJAX, frontend behavior, persistence, lifecycle, testing, and packaging.
license: GPL-2.0-or-later
metadata:
  project-type: wordpress-plugin
---

# WordPress Plugin Builder

Use this skill for WordPress plugin creation and maintenance. Preserve user data, public interfaces, stored content, compatibility, security, accessibility, and release quality.

## Start Here

1. Locate the repository root and read its AGENTS.md.
2. Inspect git status --short and preserve unrelated changes.
3. Read the plugin bootstrap, readmes, uninstall.php, tooling manifests, relevant source, generated assets, and tests.
4. Verify the actual slug, text domain, supported WordPress/PHP versions, stable identifiers, commands, and build pipeline.
5. Trace the affected behavior before editing; use relevant installed WordPress skills when available.

Treat this as reusable guidance, not a source of plugin-specific facts. Verify details against the current checkout.

## Development Workflow

Trace changes through input/editor controls, boundary validation and authorization, storage and migrations, rendering and responses, frontend state, generated assets, documentation, and backward compatibility. Preserve existing names, response shapes, block attributes, stored formats, and user-created data unless a change is explicitly authorized.

Prefer WordPress-native APIs: hooks, Settings API, Options API, metadata, post types, REST API, block registration, enqueue APIs, cron, and WP-CLI. Use namespaced or consistently prefixed identifiers. Edit source files and regenerate build output; do not hand-edit generated files.

## Security and Data

- Guard executable PHP files with defined( 'ABSPATH' ) || exit; and uninstall.php with defined( 'WP_UNINSTALL_PLUGIN' ) || exit;.
- Sanitize and validate external input; escape output in context.
- Check capabilities before privileged actions. Nonces supplement, but do not replace, authentication and authorization.
- Give REST routes explicit permission callbacks and argument schemas. Secure AJAX actions similarly.
- Use $wpdb->prepare() for dynamic SQL and bound limits for API requests and pagination.
- Never expose credentials or sensitive data in markup, JavaScript, responses, scheduled arguments, logs, or errors.
- Prefer WordPress content APIs before custom tables. Make activation and migrations rerunnable; deactivation should normally preserve data.
- Uninstall only plugin-owned data and never delete editorial content without explicit authorization.

## Blocks, Frontend, and Accessibility

Treat block.json and source files as authoritative. Preserve block names, attribute types, defaults, and saved-content behavior. Validate attributes again in PHP. For dynamic blocks, keep server rendering and save: null behavior coherent; use migrations or deprecations for authorized format changes.

Use semantic HTML, logical headings, accessible names, visible focus, keyboard operation, adequate contrast, responsive layouts, and reduced-motion support. Handle loading, empty, error, retry, and completed states. Prevent duplicate IDs, stale asynchronous responses, excessive announcements, and unexpected focus moves. Scope plugin CSS to its wrapper and avoid theme-specific assumptions.

## Accessibility Testing Workflow

Apply this workflow to affected UI behavior and requested accessibility audits, using the target and reporting policy in [AGENTS.md](AGENTS.md#accessibility-testing-policy). A focused UI fix needs relevant checks; a comprehensive audit needs broader coverage. Do not treat this checklist as a complete WCAG evaluation.

### Establish scope and automated coverage

Identify the active plugin copy, WordPress version, theme, page URLs, user roles, and affected front-end/editor/admin screens. Include relevant loading, empty, error, success, expanded, and collapsed states, plus repeated component instances. Use existing tooling such as axe-core or Pa11y; note its ruleset and WCAG coverage. Run scans after dynamic content settles and after opening affected controls. Review findings manually rather than blindly applying suggested ARIA. PHP lint, WordPress Coding Standards, and Plugin Check do not replace rendered accessibility checks.

### Manual keyboard and visual checks

- Navigate forward and backward with Tab and Shift+Tab. Use Enter, Space, arrow keys, and Escape according to the control's native behavior or documented widget pattern. Verify logical order, activation, no keyboard traps, and appropriate focus restoration when dismissing overlays. Do not require arrow-key behavior on ordinary links or buttons.
- Check visible focus throughout the interaction and ensure sticky content or overlays do not hide the focused control. Test the site's skip link from the beginning of the page: it should be discoverable early, visible on focus, and move navigation to main content. Report theme-owned failures separately; do not insert duplicate page landmarks or skip links into each plugin instance.
- Measure text contrast: at least 4.5:1 for ordinary text and 3:1 for large text (at least 18pt regular or 14pt bold). Check relevant UI boundaries, state indicators, and graphical information against the 3:1 non-text contrast requirement, accounting for WCAG exceptions. Include hover/focus states, custom colors, and image backgrounds.
- Test text enlargement to 200% without loss of content or functionality. Separately test reflow at 320 CSS pixels, equivalent to a 1280px-wide viewport at 400% browser zoom. Ordinary vertical content should not require horizontal scrolling; document legitimate two-dimensional exceptions such as maps or data tables. Record actual zoom and viewport settings rather than treating a mobile screenshot as every zoom test.
- Check pointer targets against WCAG 2.2's 24 by 24 CSS pixel minimum or its spacing/other exceptions. Verify meaning is not conveyed only by color; color-vision simulations are supplementary. Check reduced-motion and forced-colors behavior when affected.

### Content and code checks

- Give meaningful images contextual alternatives; preserve `alt=""` for decorative images. Do not automatically substitute a filename or nearby heading for intentionally empty alt text. Icon-only controls still need an accessible name.
- Prefer native controls and visible, explicitly associated form labels. Use ARIA naming when necessary, retaining the visible label in the accessible name for voice operation. Associate instructions and errors with their fields; check required/invalid states and understandable recovery guidance.
- Use headings that reflect the document structure, not visual size. Review skipped levels in context and preserve the containing page's hierarchy rather than forcing an H1 in every plugin. Verify unique IDs and valid label, description, and control references across multiple instances.
- Prefer descriptive link text that works independently. For WCAG AA, evaluate purpose using the link and its programmatically determined context; vague wording is not automatically a failure if adequate context exists.
- For supplied audio/video, check applicable synchronized captions, audio-only transcripts, and audio description requirements. A still-image caption or a video transcript alone does not replace synchronized video captions.

### Assistive technology and regression checks

Use an available screen-reader/browser pairing appropriate to the audience, such as VoiceOver with Safari or NVDA with Firefox/Chrome; add JAWS, mobile VoiceOver, or TalkBack coverage when needed. Navigate by headings, landmarks, links, and controls. Verify names, roles, expanded/checked states, focus movement, form errors, and dynamic announcements without duplicate or excessive speech. Accessibility-tree inspection is useful evidence but is not a substitute for listening to a screen reader.

For changed control names or complex interactions, test available OS voice control or Dragon using visible labels, including ambiguous duplicate names. If tools, devices, or access are unavailable, report the exact untested combinations and provide steps for human verification rather than claiming they passed.

For caption disclosures, verify opening and closing by keyboard, correct expanded state and label, no unexpected focus movement, and independent behavior when several galleries share an image. Check that content without a caption has no inert caption control. Inspect useful fallback content with JavaScript unavailable when relevant.

Report each finding with location/state, reproduction steps, expected/actual behavior, affected users, severity, and applicable criterion. Record versions and test methods, separating automated, manual, assistive-technology, and unperformed checks. Rerun the failing scenario and related regressions after a fix. Do not infer whole-site conformance or legal compliance from a plugin test.

## Validation

Run actual repository commands relevant to the change:

- PHP syntax checks on changed files.
- JavaScript/CSS lint and build commands when assets change.
- JSON parsing and referenced-asset checks for metadata changes.
- WordPress Coding Standards or Plugin Check when available.
- Browser and accessibility checks for UI changes.
- Authorized and rejected REST/AJAX requests for endpoint changes.
- Activation, migration, deactivation, and uninstall boundary checks for lifecycle changes.
- git diff --check, final diff review, and release-package inspection.

Use focused fixtures or mocks when static checks cannot establish behavior. Do not invent commands such as npm test. Do not update Tested up to or claim compatibility until the relevant WordPress version has been tested. Report unavailable tools and remaining uncertainty.

## Documentation and Release

Update README.md and readme.txt when developer- or administrator-facing behavior changes. Keep release metadata consistent when a version bump is requested. Exclude secrets and development-only files from packages. Do not commit, tag, publish, deploy, or push unless explicitly requested. Before authorized commits or pushes, verify exact scope and report the commit, branch, remote, and status.

## Ask Before

Ask before changing minimum WordPress/PHP requirements, public REST responses, block attributes or stored formats, external dependencies/services, security checks, features or backward compatibility, user-created content, or publication/deployment state.

## References

- Agent skills: <https://make.wordpress.org/ai/handbook/projects/agent-skills/>
- Block metadata: <https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/>
- Interactivity API: <https://developer.wordpress.org/block-editor/reference-guides/packages/packages-interactivity/>
- Nonces and authorization: <https://developer.wordpress.org/apis/security/nonces/>
- WAI preliminary checks: <https://www.w3.org/WAI/test-evaluate/preliminary/>
- WCAG 2.2 quick reference: <https://www.w3.org/WAI/WCAG22/quickref/>
- Reflow and exceptions: <https://www.w3.org/WAI/WCAG22/Understanding/reflow.html>
- Text contrast and large-text definitions: <https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html>
- Target size and exceptions: <https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html>
- Link purpose in context: <https://www.w3.org/WAI/WCAG22/Understanding/link-purpose-in-context.html>
