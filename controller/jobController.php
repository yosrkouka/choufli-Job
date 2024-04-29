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
                'domaine' => strtolower($job->getDomaine()),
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
public function updateJob(Job $job , $idJob): void
{
    $sql = "UPDATE job 
            SET 
                fIMG = :fIMG,
                email = :email,
                title = :title,
                salary = :salary,
                location = :location,
                domaine = :domaine,
                type = :type,
                description = :description,
                status = :status,
                deadline = :deadline
            WHERE 
                idJob = :idJob";
    
    $db = config::getConnexion();
    
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'fIMG' => $job->getFIMG(),
            'email' => $job->getEmail(),
            'title' => $job->getTitle(),
            'salary' => $job->getSalary(),
            'location' => $job->getLocation(),
            'domaine' => $job->getDomaine(),
            'type' => $job->getType(),
            'description' => $job->getDescription(),
            'status' => $job->getStatus(),
            'deadline' => $job->getDeadline(),
            'idJob' => $idJob
        ]);
        echo "Job updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
public function searchJobs($title, $domaine, $type)
{
    $db = config::getConnexion();
    $sql = "SELECT * FROM job WHERE 1";

    // Add conditions based on search parameters
    $params = [];
    if ($title !== '') {
        $sql .= " AND title LIKE :title";
        $params['title'] = '%' . $title . '%';
    }
    if ($domaine !== '') {
        $sql .= " AND domaine = :domaine";
        $params['domaine'] = $domaine;
    }
    if ($type !== '') {
        $sql .= " AND type = :type";
        $params['type'] = $type;
    }

    // Execute the query
    try {
        $query = $db->prepare($sql);
        $query->execute($params);
        $jobs = array();
        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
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
                $row['deadline']
            );
            // Add the Job object to the array
            $jobs[] = $job;
        }
        return $jobs;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
        return [];
    }
}

public function sortBy($jobs,$sortBy = 'publish') 
{
    // Define the default sorting option if none is provided
    $validSortOptions = ['deadline', 'salary', 'publish'];
    if (!in_array($sortBy, $validSortOptions)) {
        $sortBy = 'publish'; // Default sorting option
    }

    // Modify the SQL query to include sorting
    $sql = "SELECT * FROM job ORDER BY $sortBy DESC"; // Assuming "jobs" is the table name where job information is stored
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
public function searchJobsSorted($title, $domaine, $type, $sortBy)
{
    $db = config::getConnexion();
    $sql = "SELECT * FROM job WHERE 1";

    // Add conditions based on search parameters
    $params = [];
    if ($title !== '') {
        $sql .= " AND title LIKE :title";
        $params['title'] = '%' . $title . '%';
    }
    if ($domaine !== '') {
        $sql .= " AND domaine = :domaine";
        $params['domaine'] = $domaine;
    }
    if ($type !== '') {
        $sql .= " AND type = :type";
        $params['type'] = $type;
    }

    // Integrate sorting into the SQL query
    if ($sortBy === 'deadline') {
        $sql .= " ORDER BY deadline";
    } elseif ($sortBy === 'salary') {
        $sql .= " ORDER BY salary";
    } elseif ($sortBy === 'publish') {
        $sql .= " ORDER BY publish";
    }

    // Execute the query
    try {
        $query = $db->prepare($sql);
        $query->execute($params);
        $jobs = array();
        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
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
                $row['deadline']
            );
            // Add the Job object to the array
            $jobs[] = $job;
        }
        return $jobs;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
        return [];
    }
}
public function listJobsSorted($sortBy) 
{
    $db = config::getConnexion();
    // Construct the SQL query with sorting option
    $sql = "SELECT * FROM job";

    // Integrate sorting into the SQL query
    if ($sortBy === 'deadline') {
        $sql .= " ORDER BY deadline";
    } elseif ($sortBy === 'salary') {
        $sql .= " ORDER BY salary";
    } elseif ($sortBy === 'publish') {
        $sql .= " ORDER BY publish";
    }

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
                $row['deadline']
            );
            // Add the Job object to the array
            $jobs[] = $job;
        }
        return $jobs;
    } catch (Exception $e) {
        die('Error: '.$e->getMessage());
    }
}
public function getJobsPerDomain() {
    $db = config::getConnexion();
    $sql = "SELECT domaine, COUNT(*) AS count FROM job GROUP BY domaine";
    
    try {
        $stmt = $db->query($sql);
        $jobsPerDomain = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $jobsPerDomain[$row['domaine']] = $row['count'];
        }
        return $jobsPerDomain;
    } catch (Exception $e) {
        echo 'Error: '.$e->getMessage();
        return [];
    }
}




}





?>
