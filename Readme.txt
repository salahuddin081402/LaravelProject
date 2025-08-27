Scope:
------

A. Only Country & Company Module is created.[Crud]
B. Common Header with Dynamic Menu 
C. Super Admin Dashboard
D. Public Dashboard(Guest) 
E. No Login Process. But Same code will work also after Breeze Login Authentication.
F. Default User ID is set up in .env file. 

Installation:
--------------
1. Copy the folder 'TrimatricSaas' in proper place.
2. Create DB as mentioned in .env file
3. Run migration
4. Run the 'insert.sql' script manually in PhpMyAdmin

   This will insert all necessary records to test the project.

5. In .env file:

   HEADER_FORCE_USER_ID=1   /* Default user id. Super Admin's user id */
   
   You can change the ID if you want. But that user id must be there in 'Users' table.

   This .env variable is used in configuration file: config/header.php.

   Note: For testing, you do not need to make any changes in .env file.

Testing:
--------

A. Public (guest) dashboard: 
   http://localhost:8003/backend/dashboard/public   
   
   Note: No Menu will be shown.

B. Super Admin (or any logged-in / forced user) dashboard:

   http://localhost:8003/backend/dashboard

Note: Code will not be required to change even after implementing 'Auth'. 
      After 'Auth' implementation, just need to set .env variable to 'blank' only.
      like =>  HEADER_FORCE_USER_ID=
