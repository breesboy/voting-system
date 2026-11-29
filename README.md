ONLINE VOTING SYSTEM (Laravel)
Module: ITLAW701 - Advanced Web Technologies
Student: YOUR NAME - REG NUMBER

LIVE LINK
https://voting-system-1-xaey.onrender.com/

Note: the site sleeps when idle, so the first load can take about a minute.

LOGIN DETAILS
Admin: admin@vote.com / Admin@123
Voter: voter@vote.com / Voter@123
New voters can register at /register.

ADMIN FEATURES

- Login, logout and change password
- Add, view, edit and delete candidates (paginated)
- View, edit and delete voters (paginated)
- Start Voting, End Voting and Start New Election
- View current results and past elections

VOTER FEATURES

- Register, login, logout and change password
- View candidates (paginated)
- Vote once per position while voting is open
- View results and past elections

HOW THE ELECTION WORKS

1. Setup: admin adds or edits candidates and voters.
2. Open: voters vote. Candidates and voters are locked.
3. Closed: voting has ended and results stay visible.
4. Start New Election: a fresh election begins and old results are kept under Past Elections.

SECURITY

- Passwords are hashed with PHP password_hash() and checked with password_verify()
- Admin pages are protected by middleware
- One vote per voter per position, enforced in the database

TECHNOLOGY
Laravel, PHP, PostgreSQL on Render, Bootstrap
