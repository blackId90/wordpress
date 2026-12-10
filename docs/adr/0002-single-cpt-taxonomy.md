# ADR 0002: One Post Type and Taxonomies for Filtering

## Status

Accepted

## Context

Pelatihan must be listed, filtered by several dimensions, and paginated in two independent sections. A single content type with taxonomies keeps filtering structured and queryable, while separate post types per dimension would fragment the data and duplicate templates.

## Decision

Register one public post type, `pelatihan`, plus four non-hierarchical taxonomies: `jenis_pelatihan`, `kategori_pelatihan`, `metode`, and `lokasi`. Filtering and the two home sections read the `jenis_pelatihan` term to split Sertifikasi from Non Sertifikasi.

## Consequences

- Filtering is a `tax_query` over structured terms, not free-text matching.
- Sertifikasi and Non Sertifikasi are terms, so new kinds of programme need no schema change.
- Editors must assign taxonomy terms correctly; content without terms will not appear under a filter.
- Counts and pagination follow standard `WP_Query` behaviour per taxonomy query.
