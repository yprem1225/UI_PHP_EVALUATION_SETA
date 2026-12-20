
create table user(
		id int auto_increment primary key,
        full_name varchar(50) not null,
        email varchar(50) not null unique,
        password varchar(50) not null,
        phone varchar(50) not null,
        dob date not null,
        address varchar(20) not null,
        city varchar(50) not null,
        account_type varchar(50) not null,
        preferred_contact varchar(50) not null
        );
        
ALTER TABLE user MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE user MODIFY address VARCHAR(255) NOT NULL;
ALTER TABLE user MODIFY city VARCHAR(255) NOT NULL;


insert into user
(full_name,email,password,phone,dob,address,
city,account_type,preferred_contact)
values('prem','yprem@gmail.com','hello','9719192',12-09-2005,'hahhag','pume','haha','ajhjaja');
        
        
select * from user;

create table plants(
id int auto_increment primary key,
user_id int not null,
plant_name varchar(200) not null,
Botanical_Name varchar(200) not null,
category varchar(200) not null,
selling_price int not null,
ava_quantity int not null,
sunlight varchar(200) not null,
watering varchar(200) not null,
sup_email varchar(200) not null,
create_at timestamp default current_timestamp
);

alter table plants add constraint fk_events foreign key(user_id) references user(id);
select * from plants;

