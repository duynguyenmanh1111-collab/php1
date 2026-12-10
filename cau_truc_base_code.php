<?php

// 1. Viec to chuc hop ly base code se: 
//  - giup lap trinh vien toi uu trong cong tac quan ly code
//  - xay dung dc ma nguon khoa hoc 
//  - de dang ptrien , nang cap ma nguon lon hon
//  - giam cac truong hop trung lap thu muc, sinh file/folder giong ten 
//  - tao quy chuan chung , de tiep can va tang ha nang lam viec nhom 




// 2. Cau truc thu muc code base : 
//  - folder assets : su dung de chua cac file tai nguyen chung cua du an 
//     + js
//     + css
//     + cac file nhu anh, video, font, ...

//  - folder config : su dung de chua cac file ket noi , cau hinh chung cua du an
//     + env.php : su dung de cau hinh et noi
//     + helpers.php : su dung de cau hinh cac ham chung cua du an

//  - folder controllers: su dung de chua code logic cua du an - la trung tam xu ly
//     + cac file controller : xu ly theo hang muc cong viec
//     +co the to chuc them cac folder nho hon de chia nho quan ly 

//  - folder models : su dung de chua cac file cau hinh khai thac du lieu tu CSDL
//     + moi file dc to chuc de ket noi voi 1 bang chinh trong csdl

//  - folder routes : 
//     + chua cac file web.php de dat dia chi cho cac duong dan chuc nang

//  - folder views : su dung de chua cac file hien thi view(html/css/js) ra man hinh
//     + co the to chuc cac folder nho de chia quan ly
//     + moi folder dat ten theo doi tuong quan ly
//     + voi cac chuc nang dung chung nhu CRUD(creat, read, update, delete) de quan ly doi tuong 

//  - file index.php : dung de khai bao cac cau hinh hien thi truy xuat cua du an 
//     + co the hieu file index la cua et noi vs ng dung