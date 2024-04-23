<?php
require_once  'C:\xampp\htdocs\projet_git\groupeUn\model\Job.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';

class JobController
{
    public function addJob(Job $job): void
    {
        $sql = "INSERT INTO job (fIMG, email, title, salary, location, domaine, type, description, idCompany,status,publish,deadline) 
                VALUES (:fimg, :email, :title, :salary, :location, :domaine, :type, :description, :idCompany,:status,:publish,:deadline)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'fimg' => $job->getFIMG(),
                'email' => $job->getEmail(),
                'title' => $job->getTitle(),
                'salary' => $job->getSalary(),
                'location' => $job->getLocation(),
                'domaine' => $job->getDomaine(),
                'type' => $job->getType(),
                'description' => $job->getDescription(),
                'idCompany' => $job->getIdCompany(),
                'status'  => $job->getStatus(),
                'publish' =>$job->getPublish(),
                'deadline' =>$job->getDeadline() 
            ]);
            echo "Job added successfully. wait for admin confirmation!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
    public function listJobs() 
{
    $sql = "SELECT * FROM job"; // Assuming "jobs" is the table name where job information is stored
    $db = config::getConnexion();
    try {
        $stmt = $db->query($sql);
        $jobs = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Create a new Job object for each row of data retrieved from the database
            $job = new Job(
                $row['idJob'],
                $row['fIMG'],
                $row['email'],
                $row['title'],
                $row['salary'],
                $row['location'],
                $row['domaine'],
                $row['type'],
                $row['description'],
                $row['idCompany'],
                $row['Status'],
                $row['publish'],
                $row['deadline'],
            );
            // Add the Job object to the array
            $jobs[] = $job;
        }
        return $jobs;
    } catch (Exception $e) {
        die('Error: '.$e->getMessage());
    }
}

    // Other methods...

    public function getJobById($id)
    {
        $sql = "SELECT * FROM job WHERE idjob = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]); // Pass parameter as associative array
            $jobData = $query->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
            
            // Check if a job with the given ID exists
            if (!$jobData) {
                return null; // Or handle the case accordingly
            }
    
            // Create a Job object with the retrieved data
            $job = new Job(
                $jobData['idJob'],
                $jobData['fIMG'],
                $jobData['email'],
                $jobData['title'],
                (float) $jobData['salary'], // Convert salary to float
                $jobData['location'],
                $jobData['domaine'],
                $jobData['type'],
                $jobData['description'],
                $jobData['idCompany'],
                $jobData['Status'],
                $jobData['publish'],
                $jobData['deadline'],
            );
    
            return $job;
        } catch (Exception $e) {
            // Handle exceptions (e.g., database errors)
            die('Error: ' . $e->getMessage());
        }
    }
    



public function updateJobStatus($jobId, $newStatus): void
{
    $sql = "UPDATE job SET status = :status WHERE idJob = :idJob";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'status' => $newStatus,
            'idJob' => $jobId
        ]);
        echo "Job status updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

public function deleteJob($jobId): void
{

        $sql = "DELETE FROM job WHERE idJob = :idJob";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'idJob' => $jobId
            ]);
            echo "Job deleted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
}
public function viewMyJobs($userId) 
{
    $sql = "SELECT * FROM job WHERE idCompany = :userId"; // Assuming "idCompany" is the column name representing the user ID in the "job" table
    $db = config::getConnexion();
    try {
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();

        $jobs = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $job = new Job(
                $row['idJob'],
                $row['fIMG'],
                $row['email'],
                $row['title'],
                $row['salary'],
                $row['location'],
                $row['domaine'],
                $row['type'],
                $row['description'],
                $row['idCompany'],
                $row['Status'],
                $row['publish'],
                $row['deadline']
            );
            $jobs[] = $job;
        }
        return $jobs;
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
        return false;
    }
}



}





?>
