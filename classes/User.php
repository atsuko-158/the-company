<?php
  require_once "Database.php";

    //This will serve as the brain (the logic) of the 
    //application will save here[C-create R-read U-update D-delete]

    class User extends Database{
      public function store($request){
        $first_name = $request['first_name'];  //john
        $last_name = $request['last_name'];     //doe
        $username = $request['username'];       //john.doe
        $password = $request['password'];      //johndoe12345  -->6dkioa8bmoa,2354by5b5ywb56746#$%% randumpassword

        /**
         * hash the password for security reason
         */
        //johndoe12345  -->6dkioa8bmoa,2354by5b5ywb56746#$%% randumpassword
        $password = password_hash($password, PASSWORD_DEFAULT);

        /**
         * create the query string
         */
        $sql = "INSERT INTO users(`first_name`, `last_name`, `username`, `password`) VALUES('$first_name', '$last_name', '$username', '$password')";

        /**
         * execute the query string
         */
        if($this->conn->query($sql)){
          header('location: ../views');
          exit;
        }else{
          die('Error in creating the user: ' . $this->conn->error);
        }
      }

       public function login($request){
            //received the username and password from the form
          $username = $request['username'];   
          $password = $request['password'];

          #Query string
          $sql = "SELECT * FROM users WHERE username = '$username'";

          # Excute the query string
          $result = $this->conn->query($sql);

          #check if the username exist
          if($result->num_rows == 1){    //true or false?
            #check if the password  is correct
            $user = $result->fetch_assoc();
            /**
             * $user = {
             *      'id' => 2,
             *      'username'=> 'jhon.smith',
             *       'password'=> 'vbukijknuabwle3458t7u..'
             * }
             *  */
            
            if(password_verify($password,$user['password'])){
              #create session variable future use...   (when first login you tracking sareru next time youdont need input password)
              session_start();   //required
              $_SESSION['id'] = $user['id'] ;  //user id : 2
              $_SESSION['username'] = $user['username'] ;
              $_SESSION['full_name'] = $user['first_name']. " " . $user['last_name'];

              header('location: ../views/dashboard.php');
              exit;

           }else{
            die("Password is incorrect.");
           }
          }else{
            die("Username does not exist.");
          }
       }

       public function logout(){
        session_start();
        session_unset();
        session_destroy();

        header("location: ../views");  //login page
        exit;

       }

       /**
        * function to retrieve all users from the users table
        */
       public function getAllusers(){
          $sql = "SELECT id, first_name, last_name, username, photo FROM users";
          if($result = $this->conn->query($sql)){
              return $result;
          }else{
              die("Error in retrieving all users: " . $this->conn->error);
          }
       }

      //**
      //  */    get the information of the current logged-in user
      //  */

      public function getUser($id){
        $sql = "SELECT * FROM users WHERE id = $id";
        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc();
        }else{
          die("Erro in retrieving the user: " . $this->conn->error);
        }
      }

      /**
       * actual function  that perform the updating of record
       */

     public function update($request, $files){
            session_start();
            $id = $_SESSION['id']; //id of the the current logged-in user
            $first_name = $request['first_name'];
            $last_name = $request['last_name'];
            $username = $request['username'];

            # Uploaded image
            $photo = $files['photo']['name']; //travel.jpeg
            $tmp_photo = $files['photo']['tmp_name']; //temporary name in the temporary storage location

            # SQL query string
            $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";

            if ($this->conn->query($sql)) {
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = "$first_name $last_name";

                # If there is an uploaded photo, save it to the Db and save the actual image to the '/assets/images' folder
                if ($photo) {
                    $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
                    $destination = "../assets/images/$photo";

                    /**
                     * Save the image name to the Db
                     */
                    if ($this->conn->query($sql)) {
                        # Save the actual file to the images folder
                        if (move_uploaded_file($tmp_photo, $destination)) {
                            header('location: ../views/dashboard.php');
                            exit;
                        } else {
                            die("Error in moving the photo.");
                        }
                    } else {
                        die("Error in uploading the photo: " . $this->conn->error);
                    }
                }
                header('location: ../views/dashboard.php');
                exit;
            } else {
                die("Error in updating the user: " . $this->conn->error);
            }
        }

        public function delete(){
            session_start();
            $id = $_SESSION['id'];  //id of the logged-in user
            $sql = "DELETE FROM users WHERE id = $id";

            if($this->conn->query($sql)){
              $this->logout();
            }else{
                die("Error in deleting the account: " . $this->conn->error);
            }

        }
    }

?>