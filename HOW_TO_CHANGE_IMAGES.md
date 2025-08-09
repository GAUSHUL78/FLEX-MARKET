# How to Change Product Images in FlexMarket

This guide explains the different methods available for changing product images in the FlexMarket application.

## Method 1: Using the Web Interface to Upload a New Image

1. Log in to your FlexMarket account
2. Go to the Products page
3. Find the product you want to update
4. Click the "Upload New" button on the product card
5. On the update page, select a new image file from your computer
6. Click "Update Image" to save the changes

**Advantages:**
- Simple and user-friendly
- No technical knowledge required
- Handles file validation and storage automatically

**Limitations:**
- Limited to one product at a time
- Requires browser access

## Method 2: Using the Web Interface to Select an Existing Image

1. Log in to your FlexMarket account
2. Go to the Products page
3. Find the product you want to update
4. Click the "Use Existing" button on the product card
5. Select one of the available images from the gallery
6. Click "Update Image Path" to save the changes

**Advantages:**
- Reuse existing images without uploading duplicates
- Preview available images before selecting
- No need to upload files again

**Limitations:**
- Limited to images already in the uploads directory
- Limited to one product at a time

## Method 3: Directly Replacing Image Files

If you want to keep the same image filename but update the content:

1. Locate the product's current image in the `uploads/products/` directory
2. Create a backup of the existing image file
3. Replace the file with your new image, keeping the exact same filename
4. Ensure the new image has the same file extension as the original

**Advantages:**
- No database changes required
- Instant update without using the web interface
- Can be automated with scripts

**Limitations:**
- Requires server file access
- Must maintain the same filename and extension
- No validation of image dimensions or file size

## Method 4: Using the Database Update Script

For advanced users or batch updates:

1. Edit the `scripts/update_image_in_database.php` file
2. Add your product IDs and new image paths to the `$updates` array
3. Run the script via browser or command line

```php
// Example configuration in update_image_in_database.php
$updates = [
    1 => 'uploads/products/furniture.svg',
    2 => 'uploads/products/smartphone.svg'
];
```

**Advantages:**
- Update multiple products at once
- Can point to any valid image path (local or remote)
- Provides detailed success/error reporting

**Limitations:**
- Requires editing PHP code
- More technical knowledge required
- Must ensure image paths are valid

## Important Notes

- All uploaded images are stored in the `uploads/products/` directory
- Supported image formats: JPEG, PNG, GIF, WebP, SVG
- Maximum file size for uploads: 2MB
- Recommended image dimensions: 500x500 pixels
- When uploading new images, old images are not automatically deleted from the server
- Image paths in the database are relative to the project root (e.g., `uploads/products/image.jpg`)

## Troubleshooting

- If an image doesn't appear after updating, check that the file exists at the specified path
- Ensure the web server has read permissions for the image files
- Clear your browser cache if you've replaced an image but still see the old version
- Check for PHP errors in the server logs if upload fails