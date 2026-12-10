# ADR 0001: Use a Classic Theme

## Status

Accepted

## Context

The Fresh Consultant site must be reproducible on a local WordPress install with no extra tooling. The existing `ipsum` theme is a block theme that relies on `theme.json`, block templates, and a Node build step. The new site has a fixed visual spec and does not need block-based editing.

## Decision

Build `fresh-consultant` as a classic PHP theme. Templates are PHP files, styling is plain CSS, and behaviour is vanilla JavaScript. No build tool, no `theme.json`, no npm or Composer.

## Consequences

- The theme runs on a stock WordPress install with nothing to compile.
- Editors change content, not layout; templates are owned in code.
- We forgo block theme features and the block editor's template editing.
- The theme must register its own menus, sidebars, and asset enqueues in PHP.
