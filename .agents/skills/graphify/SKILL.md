---
name: graphify
description: Turn any codebase, documentation, SQL schemas, or files into a queryable knowledge graph. Provides persistent graph storage, community detection, and architectural relationships.
---

# /graphify

Turn any folder of files into a navigable knowledge graph with community detection, an honest audit trail, and outputs: interactive HTML, GraphRAG-ready JSON, and a plain-language GRAPH_REPORT.md.

## Usage

```
/graphify                                             # full pipeline on current directory
/graphify <path>                                      # full pipeline on specific path
/graphify <path> --mode deep                          # thorough extraction, richer INFERRED edges
/graphify <path> --update                             # incremental - re-extract only new/changed files
/graphify query "<question>"                          # BFS traversal - broad context
/graphify path "AuthModule" "Database"                # shortest path between two concepts
/graphify explain "ConceptName"                       # plain-language explanation of a node
```

## Overview
Graphify creates a structured, navigable knowledge graph of your project codebase, documentation, and assets.
It performs local AST parsing to extract entities, relationships, dependencies, and architectural god nodes into `graphify-out/`.
