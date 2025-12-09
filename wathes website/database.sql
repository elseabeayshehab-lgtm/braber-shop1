create TABLE product(
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    productname VARCHAR(20) NOT NULL,
    PRICEES VARCHAR(30) NOT NULL,
    des VARCHAR(30) NOT NULL,
    image VARCHAR(30),
    companyname VARCHAR(11),
);
INSERT INTO product(productname,PRICEES,des,image,companyname) VALUES("phone" ,"3000$" ,"this phone is amazing" ,"" ,"sumsoung");