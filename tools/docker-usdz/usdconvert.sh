#!/bin/sh
set -e

# usdconvert.sh
# Usage inside container: usdconvert.sh /data/input.glb /data/output.usdz
# This script attempts to export a USD file via Blender and then package it into a .usdz (zip archive).

INPUT="$1"
OUTPUT="$2"

if [ -z "$INPUT" ] || [ -z "$OUTPUT" ]; then
  echo "Usage: usdconvert.sh <input.glb> <output.usdz>"
  exit 2
fi

if [ ! -f "$INPUT" ]; then
  echo "Input file not found: $INPUT"
  exit 3
fi

TMPDIR=$(mktemp -d)
TMPUSD="$TMPDIR/$(basename "${INPUT%.*}").usd"

echo "Exporting USD via Blender to $TMPUSD"
blender --background --python /usr/local/bin/blender_export_usdz.py -- "$INPUT" "$TMPUSD"
BLEND_EXIT=$?
if [ $BLEND_EXIT -ne 0 ]; then
  echo "Blender export failed with exit $BLEND_EXIT"
  rm -rf "$TMPDIR"
  exit 4
fi

echo "Packaging USD -> USDZ (naive zip). Output: $OUTPUT"
# Naive packaging: zip the .usd and any related files into a single archive with .usdz extension.
cd "$TMPDIR"
zip -r "$TMPDIR/package.zip" . >/dev/null 2>&1 || true
mkdir -p "$(dirname "$OUTPUT")"
mv "$TMPDIR/package.zip" "$OUTPUT"

echo "Done. Created: $OUTPUT"
rm -rf "$TMPDIR"
exit 0
