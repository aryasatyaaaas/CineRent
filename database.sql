CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    dateOfBirth DATE NOT NULL,
    role VARCHAR(10) NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
);

CREATE TABLE Films (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    genreId INT(10) NOT NULL,
    title VARCHAR(50) NOT NULL,
    description VARCHAR(300) NOT NULL,
    director VARCHAR(50) NOT NULL,
    releaseYear INT(10) NOT NULL,
    stock INT(10) NOT NULL,

    FOREIGN KEY (genreId)
    REFERENCES Genres(id)
);

CREATE TABLE Rentals (
    id INT(10) AUTO_INCREMENT PRIMARY KEY,
    userId INT(10) NOT NULL,
    borrowDate DATE,
    dueDate DATE,
    returnDate DATE,
    status VARCHAR(15),
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (userId)
    REFERENCES Users(id)
);

CREATE TABLE CartItems (
    filmId INT(10),
    userId INT(10),
    addedDate DATE,
    PRIMARY KEY (filmId, userId),

    FOREIGN KEY (filmId)
    REFERENCES Films(id),

    FOREIGN KEY (userId)
    REFERENCES Users(id)
);

CREATE TABLE RentalDetails (
    rentalId INT(10),
    filmId INT(10),

    PRIMARY KEY (rentalId, filmId),

    FOREIGN KEY (rentalId)
    REFERENCES Rentals(id),

    FOREIGN KEY (filmId)
    REFERENCES Films(id)
);



