# Security

Cleck E-market is a PHP and Oracle shop. Send vulnerability reports to the repository owner. Do not put exploit detail in a public issue.

Database and mail passwords belong in `.env`, which is not committed. Copy `.env.example` and fill in the local values. Public signup can create a customer or a trader. It cannot create an admin. Pages under `Admin/` require a signed-in admin. Pages under `trader/` require a signed-in trader.

Passwords are stored as hashes. The `PASSWORD` column on `USER1` must be `VARCHAR2(255)`. An older plaintext password still signs in once, and that sign-in replaces it with a hash. Password-reset mail does not include the new password. Mail is sent only when `MAIL_USERNAME` and `MAIL_PASSWORD` are set.
