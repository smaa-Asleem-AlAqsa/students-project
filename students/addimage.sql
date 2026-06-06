Alter TABLE users
ADD image VARCHAR(255) DEFAULT Null,
ADD UNIQUE(email);
