create database Info_Sphere;
drop DATABASE Info_Sphere;
use Info_Sphere;

SELECT * from admins;
drop TABLE admins;
CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(255) NOT NULL
);

drop TABLE admin_activity;

CREATE TABLE admin_activity (
    admin_id INT,
    login_time DATETIME,
    last_active DATETIME,
    active_status BOOLEAN,
    PRIMARY KEY (admin_id),
    FOREIGN KEY (admin_id) REFERENCES admins(admin_id)
);

drop TABLE users;
SELECT * FROM users;
create table users(
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(255) NOT NULL
);
ALTER TABLE users 
ADD description TEXT DEFAULT NULL,
add profile_picture VARCHAR(255) DEFAULT 'default_profile.png';


select * from login_history;
CREATE TABLE login_history (
    login_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    login_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    logout_time DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

select * from user_activity;
CREATE TABLE user_activity (
    user_id INT NOT NULL PRIMARY KEY,
    login_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_active DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    active_status BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

select * from books;
create table books (
    book_id int AUTO_INCREMENT PRIMARY KEY,
    book_title varchar (255) not null,
    book_author varchar (255) not null,
    year_published date not NULL, -- set the format like this dd/mm/yyyy
    book_category varchar (255) not null,
    book_description longtext not null,
    book_link varchar (255) not null,
    upload_image varchar (255) not null
);

drop table books;
INSERT INTO books
    (book_title, book_author, year_published, book_category, book_description, book_link, upload_image)
VALUES
    ('Middlemarch', 'Eliot George', '1994-07-01', 'Fiction',
    'Middlemarch by George Eliot is a richly detailed novel that follows the lives of various residents in a provincial English town.',
    'https://www.gutenberg.org/cache/epub/145/pg145-images.html',
    '../images/middlemarch.jpg'),
   
    ('The Complete Works of William Shakespeare', 'William Shakespeare', '1994-01-01', 'Fiction',
    'The Complete Works of William Shakespeare by William Shakespeare is a collection of classic literary works written in the late 16th to early 17th centuries.',
    'https://www.gutenberg.org/ebooks/100.html.images',
    '../images/shakespear.jpg'),
 
    ('Alice Adventures in Wonderland', 'Caroll Lewis', '2008-06-27', 'Fiction',
     'The story follows a young girl named Alice who, feeling bored and sleepy while sitting by a riverbank, encounters a White Rabbit and follows it down a rabbit hole, plunging into a fantastical world filled with curious creatures and whimsical adventures.',
     'https://www.gutenberg.org/ebooks/11.html.images',
      '../images/alicewonderland.jpg'),
	  
	   ('Frankenstein', 'Mary Shelley', '2009-09-01', 'Fiction',
    'Frankenstein tells the tragic story of Victor Frankenstein, a scientist who creates a grotesque creature in an unorthodox experiment.',
    'https://www.gutenberg.org/ebooks/84.html.images',
    '../images/frankenstein.jpg'),
	
	 ('Ulysses', 'James Joyce', '2008-05-01', 'Fiction',
    'Ulysses is a modernist novel that chronicles the experiences of Leopold Bloom in Dublin over the course of a single day, June 16, 1904.',
    'https://www.gutenberg.org/ebooks/4300.html.images',
    '../images/ulysses.jpg'),
	
	('Narrative of the Life of Frederick Douglass an American Slave by Douglass', 'Douglass Frederick', '2006-01-12', 'Education',
    'Narrative of the Life of Frederick Douglass an American Slave by Douglass is a historical account written in the mid-19th century. The book chronicles the life of Frederick Douglass detailing his experiences as a slave and eventually a prominent abolitionist.',
    'https://www.gutenberg.org/ebooks/23.html.images',
    '../images/LifeofFrederick.jpg'),

    ('The Republic', 'Plato', '1998-10-01', 'Education',
    'It explores the nature of justice the ideal state and the role of individuals within society primarily through the character of Socrates and his discussions with various Athenian figures such as Glaucon and Thrasymachus.',
    'https://www.gutenberg.org/ebooks/1497.html.images',
    '../images/Therepublic.jpg'),

    ('The School and Society Being three lectures', 'John Dewey', '2017-01-07', 'Education',
    'The School and Society" by John Dewey is a late 19th-century collection of lectures on education highlighting the role of schools in fostering both individual and societal growth.',
    'https://www.gutenberg.org/ebooks/53910.html.images',
    '../images/theschoolandsociety.jpg'),

    ('The Century of the Child', 'Maro Francis', '2018-06-06', 'Education',
    'The Century of the Child by Ellen Key is an early 20th century sociopolitical treatise emphasizing childrens rights autonomy, and the societal factors shaping their upbringing.',
    'https://www.gutenberg.org/ebooks/57283.html.images',
    '../images/centuryofthechild.jpg'),

    ('The Salvaging of Civilization', 'Wells Herbert George', '2010-10-29', 'Education',
    'The Salvaging of Civilization by H.G. Wells is an early 20th-century political and philosophical work advocating for a unified global state to prevent war and address the dangers of societal collapse.',
    'https://www.gutenberg.org/ebooks/33889.html.images',
    '../images/salvagingofcivilization.jpg'),

    ('Principles of Political Economy', 'Mill John Stuart', '2009-09-27', 'Education',
    'Principles of Economics introduces students to fundamental concepts of economics from supply and demand to market structures and macroeconomic policies.',
    'https://www.gutenberg.org/ebooks/30107.html.images',
    '../images/principlesofeconomics.jpg'),
	
	('Jane Eyre', 'Charlotte Brontë', '1997-10-16', 'Romance',
    'Jane Eyre follows the experiences of its eponymous heroine, including her growth to adulthood and her love for Mr. Rochester.',
    'https://www.gutenberg.org/ebooks/1260.html.images',
    '../images/jane_eyre.jpg'),

    ('Sense and Sensibility', 'Jane Austen', '2001-06-17', 'Romance',
    'Sense and Sensibility follows the lives and loves of the Dashwood sisters, focusing on their contrasting approaches to romance and relationships.',
    'https://www.gutenberg.org/ebooks/161.html.images',
    '../images/jane_eyre.jpg'),

    ('Anna Karenina', 'Leo Tolstoy', '2002-09-01', 'Romance',
    'Anna Karenina is a complex novel about love, passion, and family life in Imperial Russia, revolving around the tragic romance of the titular character.',
    'https://www.gutenberg.org/ebooks/1399.html.images',
    '../images/anna_karenina.jpg'),

    ('Persuasion', 'Jane Austen', '2000-08-01', 'Romance',
    'Persuasion is a tale of enduring love and second chances, following Anne Elliot and her rekindled romance with Captain Wentworth.',
    'https://www.gutenberg.org/ebooks/105.html.images',
    '../images/persuasion.jpg'),

    ('The Age of Innocence', 'Edith Wharton', '2004-12-12', 'Romance',
    'The Age of Innocence is a poignant novel about the rigid social structures of New York City in the late 19th century and the constraints placed on love and marriage.',
    'https://www.gutenberg.org/ebooks/541.html.images',
    '../images/age_of_innocence.jpg'),
	
	('The History of the Decline and Fall of the Roman Empire', 'Edward Gibbon', '2003-06-01', 'History',
    'This monumental work traces the history of the Roman Empire, detailing its eventual collapse in the West and East over the course of centuries.',
    'https://www.gutenberg.org/ebooks/25717.html.images',
    '../images/decline_fall_roman_empire.jpg'),

    ('A Short History of the World', 'H. G. Wells', '2005-03-22', 'History',
    'A Short History of the World is an accessible overview of human history, from the dawn of civilization to the modern age, written by H.G. Wells.',
    'https://www.gutenberg.org/ebooks/35461.html.images',
    '../images/short_history_world.jpg'),

    ('The History of the Peloponnesian War', 'Thucydides', '1998-04-10', 'History',
    'The History of the Peloponnesian War recounts the ancient conflict between Athens and Sparta, providing a detailed account of the political and military events of the time.',
    'https://www.gutenberg.org/ebooks/7142.html.images',
    '../images/peloponnesian_war.jpg'),

    ('The History of England Volume 1', 'David Hume', '2001-11-19', 'History',
    'This is the first volume of David Hume\'s classic work covering the history of England from Julius Caesar\'s invasion to the Revolution of 1688.',
    'https://www.gutenberg.org/ebooks/19212.html.images',
    '../images/history_england.jpg'),

    ('Ancient States and Empires', 'John Lord', '2008-11-01', 'History',
    'Ancient States and Empires by John Lord is a late 19th-century historical account written for educational purposes offering a concise history of the ancient world spanning four thousand years.',
    'https://www.gutenberg.org/ebooks/17661.html.images',
    '../images/ancient_states_empire.jpg'),
	
	('The White House Cook Book', 'Fanny Lemira Gillette', '1999-12-12', 'Recipe',
    'A comprehensive cookbook used in the White House, featuring recipes for traditional American dishes and household tips from the late 19th century.',
    'https://www.gutenberg.org/ebooks/13923.html.images',
    '../images/white_house_cookbook.png'),

    ('The Italian Cook Book', 'Maria Gentile', '2008-01-24', 'Recipe',
    'This cookbook offers authentic Italian recipes, reflecting the traditional cooking methods and flavors of Italy.',
    'https://www.gutenberg.org/ebooks/24407.html.images',
    '../images/italian_cookbook.jpg'),

    ('The Boston Cooking-School Cook Book', 'Fannie Merritt Farmer', '2021-04-11', 'Recipe',
    'Fannie Merritt Farmers classic book on American cooking is packed with recipes and techniques from the Boston Cooking School emphasizing accurate measurements and scientific cooking.',
    'https://www.gutenberg.org/ebooks/65061.html.images',
    '../images/boston_cookbook.jpg'),

    ('The Golden Age Cook Book', 'Henrietta Latham Dwight', '2006-02-18', 'Recipe',
    'A vegetarian cookbook from the early 20th century, offering a variety of plant-based recipes.',
    'https://www.gutenberg.org/ebooks/26209.html.images',
    '../images/golden_age_cookbook.jpg'),

    ('A Plain Cookery Book for the Working Classes', 'Charles Elmé Francatelli', '2007-05-23', 'Recipe',
    'This book is a collection of simple and affordable recipes aimed at the working-class population of Victorian Britain.',
    'https://www.gutenberg.org/ebooks/22114.html.images',
    '../images/plain_cookery_book.jpg'),
	
	 ('Experimental Researches in Electricity', 'Michael Faraday', '2004-07-15', 'Technology',
    'Michael Faraday\'s landmark work detailing his experiments and discoveries in electromagnetism, forming the foundation of modern electrical engineering.',
    'https://www.gutenberg.org/ebooks/14986.html.images',
    '../images/faraday_electricity.jpg'),

    ('On the Origin of Species', 'Charles Darwin', '2001-06-24', 'Technology',
    'A revolutionary work in biology and natural history, laying the groundwork for evolutionary theory and natural selection.',
    'https://www.gutenberg.org/ebooks/1228.html.images',
    '../images/origin_of_species.jpg'),

    ('Relativity: The Special and General Theory', 'Albert Einstein', '2004-03-01', 'Technology',
    'Einstein\'s work on relativity transformed our understanding of space, time, and gravity, reshaping modern physics and technology.',
    'https://www.gutenberg.org/ebooks/5001.html.images',
    '../images/relativity.jpg'),

    ('The Electronic Mind Reader', 'Goodwin Harold', '2009-05-14', 'Technology',
    'A science fiction novel exploring the possibilities of mind-reading technologies and their implications for society and the future.',
    'https://www.gutenberg.org/ebooks/28813.html.images',
    '../images/electronic_mind_reader.jpg'),

    ('The Radio Amateurs Handbook', 'A. Frederick Collins', '2006-11-30', 'Technology',
    'A guide for amateur radio enthusiasts, covering basic radio theory, electronics, and operating techniques from the early 20th century.',
    'https://www.gutenberg.org/ebooks/6934.html.images',
    '../images/radio_amateurs_handbook.jpg'),
	
	  ('The Voyage of the Beagle', 'Charles Darwin', '1998-04-21', 'Science',
    'An account of Darwin\'s observations and discoveries during his voyage on HMS Beagle, which contributed to his development of evolutionary theory.',
    'https://www.gutenberg.org/ebooks/3704.html.images',
    '../images/voyage_beagle.jpg'),

    ('The Chemical History of a Candle', 'Michael Faraday', '2008-06-30', 'Science',
    'A series of lectures by Michael Faraday that explore the principles of combustion and chemistry using the simple example of a burning candle.',
    'https://www.gutenberg.org/ebooks/14474.html.images',
    '../images/chemical_history_candle.jpg'),

    ('Astronomy for Amateurs', 'Camille Flammarion', '2007-07-14', 'Science',
    'An introductory book on astronomy, explaining the stars, planets, and other celestial phenomena for amateur astronomers.',
    'https://www.gutenberg.org/ebooks/25267.html.images',
    '../images/astronomy_amateurs.jpg'),

    ('The island of Doctor Moreau', 'Wells H.G.', '2004-10-14', 'Science',
    'The Island of Doctor Moreau by H.G. Wells is a late 19th-century science fiction novel exploring evolution ethics in science and humanity through Edward Prendick who stranded on a mysterious island faces both literal and metaphorical monsters that challenge his understanding of what it means to be human.',
    'https://www.gutenberg.org/ebooks/159.html.images',
    '../images/island_doctor.jpg'),

    ('The Eyes Have It', 'Dick Phillip', '2010-01-06', 'Science',
    'The Eyes Have It by Philip K. Dick is an early to mid-20th-century short science fiction story that explores themes of perception and reality showing how ordinary observations can become extraordinary when seen from a different perspective.',
    'https://www.gutenberg.org/ebooks/31516.html.images',
    '../images/eyes.jpg'),
	
	 ('Treasure Island', 'Robert Louis Stevenson', '1993-12-01', 'Adventure',
    'Treasure Island is a classic adventure novel that follows young Jim Hawkins as he embarks on a perilous journey to find buried pirate treasure.',
    'https://www.gutenberg.org/ebooks/120.html.images',
    '../images/treasure_island.jpg'),

    ('The Adventures of Tom Sawyer', 'Mark Twain', '1993-05-01', 'Adventure',
    'This novel follows the mischievous Tom Sawyer and his adventures along the Mississippi River, exploring themes of childhood and freedom.',
    'https://www.gutenberg.org/ebooks/74.html.images',
    '../images/adventures_tom_sawyer.jpg'),

    ('The Call of the Wild', 'Jack London', '1997-09-01', 'Adventure',
    'This novel tells the story of Buck, a domesticated dog who returns to the wild in the Yukon Territory during the Klondike Gold Rush.',
    'https://www.gutenberg.org/ebooks/215.html.images',
    '../images/call_of_wild.jpg'),

    ('The Count of Monte Cristo', 'Alexandre Dumas', '2004-09-01', 'Adventure',
    'An epic tale of an innocent man wrongfully imprisoned who seeks revenge and discovers the true meaning of justice.',
    'https://www.gutenberg.org/ebooks/1184.html.images',
    '../images/count_of_monte_cristo.jpg'),

    ('Robinson Crusoe', 'Daniel Defoe', '1994-04-01', 'Adventure',
    'The story of a man shipwrecked on a deserted island, detailing his survival and adventures as he learns to adapt to his new life.',
    'https://www.gutenberg.org/ebooks/521.html.images',
    '../images/robinson_crusoe.jpg');


drop table comments
select * from comments;
CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    comment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

drop table ratings;
select * from ratings;
CREATE TABLE ratings (
    rating_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

drop table library_status;
select * from library_status;
CREATE TABLE library_status (
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    status VARCHAR(20),
    PRIMARY KEY (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);

