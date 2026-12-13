GIVINGBRIDGE ADMIN APPROVAL UPDATE

1. Back up your project folder and export your givingbridge database from phpMyAdmin.
2. Verify config/database.php points to givingbridge on port 3307.
3. In phpMyAdmin select givingbridge > SQL; run sql/approval_migration.sql once.
4. Copy these files into C:\xampp\htdocs\givingbridge, preserving the folder structure:
   public/signup.php, public/login.php, public/approvals.php,
   includes/bootstrap.php, includes/header.php.
   IMPORTANT: overwrite only these five existing files; the approvals.php file is new.
5. Log in as existing active Administrator; open /givingbridge/public/approvals.php.
6. Register a NEW donor with signup.php. Login should be blocked as pending.
7. As admin approve them; donor can now log in. Test rejection with a second new donor.
8. Confirm an active account still works and all CRUD pages still load.

Existing users remain active. New registrations default to pending.
The approval page only processes donor accounts with pending status.
For public deployment: add rate limiting, email verification, admin notifications, audit logs and secure production credentials.
