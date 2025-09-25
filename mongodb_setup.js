// MongoDB setup instructions
// Run these commands in the Mongo shell or MongoDB client

use testdb

// Profiles collection will be created automatically by PHP when inserting/updating
// Example of creating an index on email for faster queries
db.profiles.createIndex({ email: 1 }, { unique: true })
