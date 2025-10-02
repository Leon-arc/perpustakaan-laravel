USE perpustakaan_laravel;

ALTER TABLE books ADD COLUMN cover_image VARCHAR(255) NULL AFTER sinopsis;

-- Check the result
DESCRIBE books;
