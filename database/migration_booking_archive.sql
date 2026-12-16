SET @archive_column_missing = (
    SELECT COUNT(*) = 0
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'bookings'
      AND COLUMN_NAME = 'archived_at'
);
SET @archive_column_sql = IF(
    @archive_column_missing,
    'ALTER TABLE bookings ADD COLUMN archived_at DATETIME DEFAULT NULL AFTER status',
    'SELECT 1'
);
PREPARE archive_column_stmt FROM @archive_column_sql;
EXECUTE archive_column_stmt;
DEALLOCATE PREPARE archive_column_stmt;

SET @archive_index_missing = (
    SELECT COUNT(*) = 0
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'bookings'
      AND INDEX_NAME = 'idx_bookings_archive_status'
);
SET @archive_index_sql = IF(
    @archive_index_missing,
    'ALTER TABLE bookings ADD INDEX idx_bookings_archive_status (archived_at, status, created_at)',
    'SELECT 1'
);
PREPARE archive_index_stmt FROM @archive_index_sql;
EXECUTE archive_index_stmt;
DEALLOCATE PREPARE archive_index_stmt;
