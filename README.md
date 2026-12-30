# Basic Banking System

A small web app for moving money between users. I built it in 2021 as a Sparks Foundation internship project.

**Built with:** PHP, MySQL, HTML, CSS and Bootstrap

## What it does

- Lists all users with their balances
- Creates new users
- Transfers money from one user to another
- Shows the history of every transfer

A transfer is refused if the balance is too low, the amount is not a whole number above zero, or the sender and receiver are the same. Both balances and the history are updated together, so a failed transfer changes nothing.

## Run it locally

You need PHP 7.1 or newer and MySQL. [XAMPP](https://www.apachefriends.org/) includes both.

1. Copy the `Banking-System-1` folder into XAMPP's `htdocs` folder.
2. Start Apache and MySQL.
3. In phpMyAdmin, create a database called `indian_bank` and import `Banking-System-1/sql/indian_bank.sql`.
4. If your MySQL login is different, change it in `Banking-System-1/config.php`.
5. Open `http://localhost/Banking-System-1/`.

## Project structure

| File | Purpose |
|---|---|
| `index.php` | Home page |
| `transfermoney.php` | List of users |
| `selecteduserdetail.php` | One user, and the transfer form |
| `createuser.php` | New user form |
| `transactionhistory.php` | Past transfers |
| `functions.php` | Transfer rules and safe page output |
| `config.php` | Database connection |

## Limits

This is a learning project, not a real bank. It has no login, so anyone who can open it can move money. Run it only on your own computer. The sample users are made up.
