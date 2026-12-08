#!/bin/bash

# Simple script to package the Vanryx WooCommerce plugin

PLUGIN_NAME="vanryx-woocommerce"
ZIP_FILE="${PLUGIN_NAME}.zip"

# Remove existing zip if it exists
if [ -f "$ZIP_FILE" ]; then
    rm "$ZIP_FILE"
fi

# Create a temporary directory for packaging
mkdir -p "$PLUGIN_NAME"

# Copy files to the temporary directory
cp vanryx-woocommerce.php "$PLUGIN_NAME/"
cp README.md "$PLUGIN_NAME/"
cp LICENSE "$PLUGIN_NAME/"
cp readme.txt "$PLUGIN_NAME/"
cp -r includes "$PLUGIN_NAME/"
cp -r assets "$PLUGIN_NAME/"

# Create the zip file
zip -r "$ZIP_FILE" "$PLUGIN_NAME"

# Clean up
rm -rf "$PLUGIN_NAME"

echo "Plugin packaged into ${ZIP_FILE}"
