  <?php
           class dbconnect
               {
                 function dbconnect()
                  {
                    mysql_connect('localhost','root','') or die(" Cannot Connect to Database Server ");
                    mysql_select_db('ehealthcare') or die(" Cannot Select Database  ");
                  }
               }
      ?>
