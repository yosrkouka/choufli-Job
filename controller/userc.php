<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';


class userC{
    public function userlist() {
        
        $sql = "SELECT * FROM user";
        $db = config::getConnexion();
        try {
            $stmt = $db->query($sql);
            $users = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Create a new user object for each row of data retrieved from the database
                $user = new user(
                    $row['id'],               // User ID
                    $row['nom'],              // User's first name
                    $row['prenom'],           // User's last name
                    $row['email'],            // User's email
                    $row['dateN'],            // User's date of birth
                    $row['mdp'],             // User's password
                    $row['role'],             // User's role (e.g., job seeker or employer)
                    $row['domain'],           // User's domain (area of expertise)
                    $row['region'],           // User's region (location)
                    $row['skills'],           // User's skills
                    $row['job_type'],         // User's job_type
                    $row['experience'], 
                    '','','','','','','','','','', $row['status']     // User's experience level
                );
                
                // Add the user object to the array
                $users[] = $user;
            }
            return $users;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function lastId(): int {
        $db = config::getConnexion();
        try {
            // Prepare and execute the query to retrieve the last inserted ID
            $stmt = $db->query("SELECT MAX(id) AS last_id FROM user");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Extract the last ID from the result array
            $lastId = $result['last_id'] ?? 0;
            
            // Convert the last ID to an integer and return it
            return (int)$lastId;
        } catch (Exception $e) {
            // Handle any errors that occur during the query
            die('Error: ' . $e->getMessage());
        }
    }
    
    
    
    

    
    public function deleteUser($Id): void
{

        $sql = "DELETE FROM user WHERE id = :id";
        $db = config::getConnexion();
        try {
            
            $query = $db->prepare($sql);
            $query->execute([
                'id' => $Id
            ]);
            echo "Job deleted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
}
public function load(): void
{
    $sql = "DELETE FROM user WHERE email = ''";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute();
        echo "Empty email rows deleted successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
    
    
}
public function reload(){
    $sql = "DELETE FROM user WHERE status = 'unverified'";
$db = config::getConnexion();
try {
    $query = $db->prepare($sql);
    $query->execute();
    echo "Empty email rows deleted successfully!";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
}



/*public function addUser(User $user): bool
{
    // Check if the email already exists
   

    // If the email doesn't exist, proceed with adding the user
    $sql = "INSERT INTO user (id, nom, prenom, email, dateN, mdp, role, domain, region, skills, job_type, experience, about, adresse, company_name, description, site, facebook, twitter, linkedin, portfolio, logo, status) 
            VALUES (:id, :nom, :prenom, :email, :dateN, :mdp, :role, :domain, :region, :skills, :job_type, :experience, :about, :adresse, :company_name, :description, :site, :facebook, :twitter, :linkedin, :portfolio, :logo, :status)";
    
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);

        // Execute the prepared statement with the User object's values
        $query->execute([
            ':id' => $user->getId(),
            ':nom' => $user->getName(),
            ':prenom' => $user->getSurname(),
            ':email' => $user->getEmail(),
            ':dateN' => $user->getDateOfBirth(),
            ':mdp' => $user->getPassword(),
            ':role' => $user->getRole(),
            ':domain' => $user->getDomain(),
            ':region' => $user->getRegion(),
            ':skills' => $user->getSkills(),
            ':job_type' => $user->getJobType(),
            ':experience' => $user->getExperience(),
            ':about' => $user->getAbout(),
            ':adresse' => $user->getAddress(),
            ':company_name' => $user->getCompanyName(),
            ':description' => $user->getDescription(),
            ':site' => $user->getWebsite(),
            ':facebook' => $user->getFacebook(),
            ':twitter' => $user->getTwitter(),
            ':linkedin' => $user->getLinkedin(),
            ':portfolio' => $user->getPortfolio(),
            ':logo' => $user->getLogo(),
            ':status' => $user->getStatus()
        ]);

        // User added successfully, return true
        return true;
    } catch (Exception $e) {
        // Error occurred, return false
        return false;
    }
}*/
// Function to check if an email already exists
public function isEmailExists($email): bool
{
    $db = config::getConnexion();
    $query = $db->prepare("SELECT COUNT(*) as count FROM user WHERE email = :email");
    $query->execute([':email' => $email]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result['count'] > 0; // If count > 0, email exists, otherwise it doesn't
}



public function addUser(User $user): void
    {
        echo 'username =';
echo $user->getName();
        $sql = "INSERT INTO user (id, nom, prenom, email, dateN, mdp, role, domain, region, skills, job_type, experience, about, adresse, company_name, description, site, facebook, twitter, linkedin, portfolio, logo,status) 
                VALUES (:id, :nom, :prenom, :email, :dateN, :mdp, :role, :domain, :region, :skills, :job_type, :experience, :about, :adresse, :company_name, :description, :site, :facebook, :twitter, :linkedin, :portfolio, :logo,:status)";
        
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
    
            // Execute the prepared statement with the User object's values
            $query->execute([
                ':id' => $user->getId(),
                ':nom' => $user->getName(),
                ':prenom' => $user->getSurname(),
                ':email' => $user->getEmail(),
                ':dateN' => $user->getDateOfBirth(),
                ':mdp' => $user->getPassword(),
                ':role' => $user->getRole(),
                ':domain' => $user->getDomain(),
                ':region' => $user->getRegion(),
                ':skills' => $user->getSkills(),
                ':job_type' => $user->getJobType(),
                ':experience' => $user->getExperience(),
                ':about' => $user->getAbout(),
                ':adresse' => $user->getAddress(),
                ':company_name' => $user->getCompanyName(),
                ':description' => $user->getDescription(),
                ':site' => $user->getWebsite(),
                ':facebook' => $user->getFacebook(),
                ':twitter' => $user->getTwitter(),
                ':linkedin' => $user->getLinkedin(),
                ':portfolio' => $user->getPortfolio(),
                ':logo' => $user->getLogo(),
                ':status' => $user->getstatus()
            ]);
    
            echo "User added successfully. Wait for admin confirmation!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
    


    function updateUser($user) {
        
        // SQL query to update the user in the database
        $sql = "UPDATE user SET
                nom = :nom,
                prenom = :prenom,
                email = :email,
                dateN = :dateN,
                mdp = :mdp,
                role = :role,
                domain = :domain,
                region = :region,
                `job_type` = :job_type,
                skills = :skills,
                experience = :experience,
                about = :about,
                adresse = :adresse,
                `company_name` = :company_name,
                description = :description,
                site = :site,
                facebook = :facebook,
                twitter = :twitter,
                linkedin = :linkedin,
                portfolio = :portfolio,
                logo = :logo
            WHERE id = :id";
    
        // Get a database connection
        $db = config::getConnexion();
        
        try {
            // Prepare the query
            $req = $db->prepare($sql);
            
            // Bind the user object properties to the query parameters
            $req->bindValue(':id', $user->getId());
            $req->bindValue(':nom', $user->getName());
            $req->bindValue(':prenom', $user->getSurname());
            $req->bindValue(':email', $user->getEmail());
            $req->bindValue(':dateN', $user->getDateOfBirth());
            $req->bindValue(':mdp', $user->getPassword());
            $req->bindValue(':role', $user->getRole());
            $req->bindValue(':domain', $user->getDomain());
            $req->bindValue(':region', $user->getRegion());
            $req->bindValue(':job_type', $user->getJobType());
            $req->bindValue(':skills', $user->getSkills());
            $req->bindValue(':experience', $user->getExperience());
            $req->bindValue(':about', $user->getAbout());
            $req->bindValue(':adresse', $user->getAddress());
            $req->bindValue(':company_name', $user->getCompanyName());
            $req->bindValue(':description', $user->getDescription());
            $req->bindValue(':site', $user->getWebsite());
            $req->bindValue(':facebook', $user->getFacebook());
            $req->bindValue(':twitter', $user->getTwitter());
            $req->bindValue(':linkedin', $user->getLinkedIn());
            $req->bindValue(':portfolio', $user->getPortfolio());
            $req->bindValue(':logo', $user->getLogo());
            
            $req->execute();
            
            // Optionally, you could redirect to another page or display a success message here.
            
        } catch (Exception $e) {
            // Handle any exceptions that occur
            echo "Error: " . $e->getMessage();
        }
    }
    


        // Existing methods...
        
        public function updateStatus($Id, $newStatus): void
        {
            $sql = "UPDATE user SET status = :status WHERE id = :id";
            $db = config::getConnexion();
            try {
                $query = $db->prepare($sql);
                $query->execute([
                    'status' => $newStatus,
                    'id' => $Id
                ]);
                echo "User status updated successfully!";
            } catch (Exception $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
        public function updateRole($Id, $newrole): void
        {
            $sql = "UPDATE user SET role = :role WHERE id = :id";
            $db = config::getConnexion();
            try {
                $query = $db->prepare($sql);
                $query->execute([
                    'role' => $newrole,
                    'id' => $Id
                ]);
                echo "User status updated successfully!";
            } catch (Exception $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    

    public function mailing($email, $subject, $body, $altbody) {
        $mail = new PHPMailer(true);
        try {
            // Configure PHPMailer with SMTP settings
            $mail->isSMTP();
            $mail->Host = 'live.smtp.mailtrap.io'; // SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'api'; // SMTP username
            $mail->Password = 'bdce02c75960111b2d0342514c11e37c'; // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Encryption method
            $mail->Port = 587; // SMTP port

            // Set the sender and recipient
            $mail->setFrom('mailtrap@demomailtrap.com', 'choufli job border');
            $mail->addAddress($email); // Recipient email

            // Set the email subject and body
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = $altbody;

            // Send the email
            $mail->send();
            echo "Welcome email sent successfully!";
        } catch (Exception $e) {
            // Handle email sending error
            echo "Failed to send welcome email: " . $mail->ErrorInfo;
        }
    }
    function connexionUser($email,$mot_de_passe){
        $sql="SELECT * FROM user WHERE email='" . $email . "' and mot_de_passe = '". $mot_de_passe."'";
        $db = config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();
            $count=$query->rowCount();
            if($count==0) {
                $message = "pseudo ou le mot de passe est incorrect";
            } else {
                $x=$query->fetch();
                $message = $x['role'];
            }
        }
        catch (Exception $e){
                $message= " ".$e->getMessage();
        }
      return $message;
    }
    /*
    public function sortUsers($sortby) {
        try{ $query = "SELECT id,               
            nom,              
            prenom,           
            email,            
            dateN,            
           mdp,            
            role,             
            domain,           
            region,          
            skills,          
            job_type,        
            experience  FROM user ORDER BY $sortby ASC";
         $db = Config::getConnexion();
         $result = $db->query($query);
         $list = array();
         if ($result->rowCount() > 0) {
             while($row = $result->fetch()) {
                 $list[] = $row;
             }
         }
         return $list;} catch (PDOException $e) {
             die("Error occurred:" . $e->getMessage());
         }
 
     }*/

     //tri

     public function sortUsers($sortby) {
        try{ $query = "SELECT * FROM user ORDER BY $sortby ASC";
         $db = Config::getConnexion();
         $result = $db->query($query);
         $list = array();
         if ($result->rowCount() > 0) {
             while($row = $result->fetch()) {
                $user = new user(
                    $row['id'],               // User ID
                    $row['nom'],              // User's first name
                    $row['prenom'],           // User's last name
                    $row['email'],            // User's email
                    $row['dateN'],            // User's date of birth
                    $row['mdp'],             // User's password
                    $row['role'],             // User's role (e.g., job seeker or employer)
                    $row['domain'],           // User's domain (area of expertise)
                    $row['region'],           // User's region (location)
                    $row['skills'],           // User's skills
                    $row['job_type'],         // User's job_type
                    $row['experience'], 
                    '','','','','','','','','','', $row['status']     // User's experience level
                );
                $users[] = $user;
             }
         }
         return $users;} catch (PDOException $e) {
             die("Error occurred:" . $e->getMessage());
         }
 
     }

     //recherche 
     /*
     function searchUsers($noml){
        try {
            $db = Config::getConnexion();
            $query = $db->prepare('SELECT id,               
                nom,              
                prenom,           
                email,            
                dateN,            
                mdp,            
                role,             
                domain,           
                region,          
                skills,          
                job_type,        
                experience  
            FROM user WHERE nom like :nom');
            $query->bindValue(':nom', $noml); // Changed $nom to $noml
            $query->execute();
            $result = $query->fetchAll();
            return $result;
        } catch (PDOException $e) {
            die("Error occurred:" . $e->getMessage());
        }
    }
    */

    function searchUsers($id_local) {
        try {
            $db = Config::getConnexion();
            $query = $db->prepare('SELECT * FROM user WHERE nom like :nom');
            $query->bindValue(':nom', $id_local);
            $query->execute();
            $users = []; // Initialize an empty array to store users
            if ($query->rowCount() > 0) {
                while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                    // Create a new user object and add it to the users array
                    $user = new user(
                        $row['id'],               // User ID
                        $row['nom'],              // User's first name
                        $row['prenom'],           // User's last name
                        $row['email'],            // User's email
                        $row['dateN'],            // User's date of birth
                        $row['mdp'],             // User's password
                        $row['role'],             // User's role (e.g., job seeker or employer)
                        $row['domain'],           // User's domain (area of expertise)
                        $row['region'],           // User's region (location)
                        $row['skills'],           // User's skills
                        $row['job_type'],         // User's job_type
                        $row['experience'], 
                        '','','','','','','','','','', $row['status']     // User's experience level
                    );
                    $users[] = $user; // Add the user object to the users array
                }
            }
            return $users; // Return the array of users
        } catch (PDOException $e) {
            die("Error occurred:" . $e->getMessage());
        }
    }
    
    
}
?>