# ADR 0003: Store Detail Content in Simple Post Meta

## Status

Accepted

## Context

A pelatihan detail page needs a date, inclusions, modules, requirements, facilities, training method, and schedule. These are small, repeated, structured blocks. A dedicated table or plugin framework would add complexity without benefit for this site.

## Decision

Store detail content in post meta under `_fc_` keys. Provide one meta box with plain fields and textareas. Parse module, line-list, and schedule textareas into arrays at read time with defensive parsers.

## Consequences

- Detail data travels with the post and is edited in the normal post editor.
- The textarea format is simple for editors but must be parsed; malformed rows are skipped without warnings.
- No custom database schema to migrate or maintain.
- Structured querying of detail fields is limited; use taxonomies for anything that must be filtered.
