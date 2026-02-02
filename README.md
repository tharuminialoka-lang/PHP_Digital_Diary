# Digital Diary Website

A beautiful and functional digital diary web application built with PHP and MySQL, featuring user authentication, journal entry management, and advanced search/filtering capabilities.

## Features

✅ **User Authentication**
- Register new accounts with email validation
- Secure login with password hashing
- Session management
- Logout functionality

✅ **Write Journal Entries**
- Create entries with title and content
- Auto-store date and time
- Add mood/emoji tags (😊 😢 😡 🤩 😐 😴)

✅ **View Past Journals**
- Display entries in chronological order (latest first)
- Click to view full entry details
- See mood indicators and timestamps

✅ **Search & Filter**
- Search by keyword (title/content)
- Filter by date range
- Filter by mood/emoji

✅ **Edit & Delete Entries**
- Update title, content, or mood
- Delete entries with confirmation dialog
- Track when entries were last modified

✅ **Responsive Design**
- Mobile-friendly interface
- Works on desktop, tablet, and mobile devices
- Clean and modern UI

## Installation

### Prerequisites
- XAMPP (or similar local server with PHP and MySQL)
- PHP 7.0 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Create Database**
   - Visit `http://localhost/digital%20diary/setup.php`
   - This will automatically create the database and required tables

2. **Access the Application**
   - Go to `http://localhost/digital%20diary/`
   - Register a new account
   - Start writing your journal entries!

## File Structure

```
digital diary/
├── config.php              # Database configuration and session setup
├── index.php               # Login/Register page
├── dashboard.php           # Main dashboard with entry management
├── view_entry.php          # View single entry details
├── edit_entry.php          # Edit entry content
├── logout.php              # Logout functionality
├── setup.php               # Database setup script
├── style.css               # All styling
└── README.md               # This file
```

## Database Schema

### Users Table
- `id` (INT, Primary Key)
- `username` (VARCHAR, Unique)
- `email` (VARCHAR, Unique)
- `password` (VARCHAR, Hashed)
- `created_at` (TIMESTAMP)

### Journals Table
- `id` (INT, Primary Key)
- `user_id` (INT, Foreign Key)
- `title` (VARCHAR)
- `content` (LONGTEXT)
- `mood` (VARCHAR)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- XSS protection headers
- Email validation

## Usage Guide

### Register
1. Click "Register here" on the login page
2. Enter username, email, and password
3. Click "Register"
4. Login with your credentials

### Write Entry
1. Go to Dashboard
2. Fill in the entry title and content
3. (Optional) Select your mood
4. Click "Save Entry"

### View Entry
- Click "View" button on any entry card
- See full content, date, and mood

### Edit Entry
- Click "Edit" button on any entry
- Modify title, content, or mood
- Click "Save Changes"

### Delete Entry
- Click "Delete" button
- Confirm deletion in the modal
- Entry is permanently removed

### Search & Filter
1. Use the search box to find entries by keyword
2. Filter by mood from dropdown
3. Select date range (from/to)
4. Click "Apply Filters"
5. Click "Clear Filters" to reset

## Mood Options

- 😊 Happy
- 😢 Sad
- 😡 Angry
- 🤩 Excited
- 😐 Neutral
- 😴 Tired

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Future Enhancements

- Export entries to PDF
- Categories/tags system
- Rich text editor
- Image uploads
- Sharing entries
- Backup/restore functionality
- Dark mode theme

## License

This project is free to use and modify for personal use.

## Support

For issues or questions, please check the installation steps or ensure your XAMPP server is running properly.
