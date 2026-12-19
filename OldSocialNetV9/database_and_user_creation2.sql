create database if not exists scn8 char set utf8mb4 collate utf8mb4_general_ci;
create user if not exists 'adminscn'@'localhost' identified by 'admin';
grant all privileges on scn8.* to 'adminscn'@'localhost';
create user if not exists 'userscn'@'localhost' identified by 'user';
grant select,update,delete,insert on scn4.* to 'userscn'@'localhost';
use scn8; 
create table qaqc(
id int primary key auto_increment,
fname varchar(50) not null,
lname varchar(100) not null,
suggestions text not null)



INSERT INTO `qaqc` (`fname`, `lname`, `suggestions`) VALUES
( 'Josip', 'Bošnjak', 'Errors needs to be deal it.'),
( 'Josip', 'Bošnjak', 'There is multiple insertion on submit. Needs to deal with it.'),
( 'Josip', 'Bošnjak', 'There is multiple insertion on submit. Needs to deal with it.'),
('Josip', 'Bošnjak', 'On refresh, same value has been inserted. Need to fix that.'),
( 'Josip', 'Bošnjak', 'test'),
( 'Josip', 'Bošnjak', 'Take me to the first page please.');

CREATE TABLE `registration` (
  `id` int primary key auto_increment,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `sex` varchar(1) NOT NULL,
  `dateofbirth` date NOT NULL,
  `cityofbirth` varchar(50) NOT NULL,
  `countryofbirth` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `profilepicture` varchar(255) NOT NULL
) ;

CREATE TABLE `kvaliteta` (
  `id` int primary key auto_increment not null,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(150) NOT NULL,
  `suggestion` varchar(255) NOT NULL
);

INSERT INTO `kvaliteta` ( `firstname`, `lastname`, `suggestion`) VALUES
( '', '', ''),
('Josip', 'Bošnjak', 'Bok. Moje ime je Josip. Ovo je moj prvi upis u bazu podataka. Trebalo bi poboljšati dizajn stranice i trebalo bi se poboljšati da ne piše na stranici undefined variables. To piše jer su varijable trebale biti deklarirane na početku. Lijep pozdrav.'),
( 'Ivan', 'Ivić', 'Veličina polja za feedback mi se ne sviđa. Trebalo bi to promijeniti.'),
( 'Ryno', 'gt4', 'Hello i do not understand lot of this stuff on this website. Can you add some translation on english please? I would appreciate it.'),
( 'Josip', 'Bošnjak', 'Napravljen unos feedbacka za stranicu. Popraviti bug koji dodaje prazno mjesto u tablicu. Napraviti neki captcha za odgodu novog unosa.'),
( 'Josip', 'Bošnjak', 'Sada treba napraviti registracijsku formu. Treba napraviti i stranicu koja omogućuje adminu da  uređuje feedbackove. Feedbackove može vidjeti samo admin.');


CREATE TABLE `uloge` (
  `id` int(11) NOT NULL primary key auto_increment,
  `user_id` int(11) NOT NULL,
  `uloga` enum('Administrator','Korisnik','Banovani korisnik','') NOT NULL
) ;

CREATE TABLE `profilna` (
  `id` int(11) NOT NULL primary key auto_increment,
  `imageId` tinyint(4) NOT NULL,
  `imageType` varchar(25) NOT NULL,
  `imageData` longblob NOT NULL
);
alter table registration add column `email` varchar(255) NOT NULL unique;

INSERT INTO `registration` (`id`, `fname`, `lname`, `sex`, `dateofbirth`, `cityofbirth`, `countryofbirth`, `pass`, `profilepicture`, `email`) VALUES
(1, 'Josip', 'Bošnjak', 'm', '1992-11-05', 'WIntherthur', 'Švicarska', 'test1234', 0x732d6c31363030202836292e77656270, 'jbosnjak3@gmail.com'),
(2, 'Ivan', 'Ivić', 'm', '1984-08-11', 'Bern', 'Švicarska', 'mojdomješvicarska', 0x46425f494d475f313733363230303235313431332e6a7067, 'iivic@gmail.com'),
(3, 'Petra', 'Martić', 'z', '1965-12-28', 'Zagren', 'Hrvatska', 'volimtenis', 0x57494e5f32303137303130335f31305f32375f34375f50726f2e6a7067, 'pmartic@hotmail.com'),
(4, 'Marko', 'Markić', 'm', '1985-05-06', 'Požega', 'Hrvatska', 'volimhrvatsku', '', 'mmarkic15@gmail.com'),
(5, 'Kojaideja', 'Majketi', 'z', '1998-08-08', 'Sarajevo', 'Bosna i Hercegovina', 'štatibi', '', 'kojaideja@gmail.com'); 

alter table uloge add column email varchar(255) unique;
alter table uloge add constraint email_fk foreign key(email) references registration(email); 
alter table uloge modify column user_id int null;

CREATE TABLE `imagehistory` (
  `id` int(11) NOT NULL primary key auto_increment,
  `useremail` varchar(255) NOT NULL,
  `imageId` tinyint(4) NOT NULL,
  `imageType` varchar(25) NOT NULL,
  `imageData` longblob NOT NULL, 
  CONSTRAINT `uemail_fk` FOREIGN KEY (`useremail`) REFERENCES `registration` (`email`) 
);

alter table profilna add column email varchar(255) not null;
alter table profilna modify column email varchar(255) null;
alter table profilna add constraint username foreign key(email) references registration(email); 

create table obavljeno(
id int not null primary key auto_increment,
obavljeno tinyint not null,
user_id int(11) not null,
CONSTRAINT `userid_fk` FOREIGN KEY (`user_id`) REFERENCES `registration` (`id`) on update cascade on delete cascade);

create table serial_number(
id int primary key auto_increment,
serial varchar(255) unique);

create table profile_image_history(
id int primary key auto_increment,
image_serial varchar(255) unique,
imageId tinyint(4),
imageType varchar(25),
imageData longblob,
email varchar(255),
index user_indexes_in (email),
constraint emailfk foreign key emailfk (email) references registration(email) on update cascade on delete cascade,
constraint serial_fk foreign key serial_fk (image_serial) references serial_number(serial) on update cascade on delete cascade);

