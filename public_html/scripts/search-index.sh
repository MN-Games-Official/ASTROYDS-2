#!/usr/bin/env bash

# Helper script to search through blog posts and create a simple JSON index
# Usage: ./scripts/search-index.sh

# Change to public_html/blog/posts
cd "$(dirname "$0")/../blog/posts"

echo "Building simple search index for blog posts..."

INDEX_FILE="../../data/search-index.json"
INDEX_DATA="["

FIRST=1
for POST in *.php; do
    if [ "$POST" = "index.php" ]; then continue; fi

    TITLE=$(grep '\$title =' "$POST" | cut -d'"' -f2)
    DESC=$(grep '\$description =' "$POST" | cut -d'"' -f2)
    URL="/blog/posts/$POST"

    if [ $FIRST -eq 1 ]; then
        FIRST=0
    else
        INDEX_DATA="$INDEX_DATA,"
    fi

    INDEX_DATA="$INDEX_DATA{\"title\":\"$TITLE\",\"description\":\"$DESC\",\"url\":\"$URL\"}"
done

INDEX_DATA="$INDEX_DATA]"

# Create data directory if it doesn't exist
mkdir -p ../../data

echo "$INDEX_DATA" > "$INDEX_FILE"
echo "Search index built and saved to $INDEX_FILE"
