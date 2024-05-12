<?php
require_once  'C:\xampp\htdocs\projet_git\groupeUn\model\Application.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
class appController
{
    public function addApplication(Application $application): void
    {
        $sql = "INSERT INTO application (idJob, subDate, coverLetter, resume, xpLevel, appStatus, evaluation) 
                VALUES (:idJob, :subDate, :coverLetter, :resume, :xpLevel, :appStatus, :evaluation)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'idJob' => $application->getJobId(),
                'subDate' => $application->getSubDate(),
                'coverLetter' => $application->getCoverLetter(),
                'resume' => $application->getResume(),
                'xpLevel' => $application->getXpLevel(),
                'appStatus' => $application->getAppStatus(),
                'evaluation' => $application->getEvaluation()
            ]);
            echo "Application submitted successfully!";
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function listApplications($jobId) 
    {
        $sql = "SELECT * FROM application WHERE idJob = :jobId";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute(['jobId' => $jobId]);
            $applications = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $application = new Application(
                $row['idApp'],
                $row['subDate'],
                $row['coverLetter'],
                $row['resume'],
                $row['xpLevel'],
                $row['appStatus'],
                $row['idJob'],
                $row['evaluation'],1);
                $applications[] = $application;
            }
            return $applications;
        } catch (Exception $e) {
            die('Error: '.$e->getMessage());
        }
    }
    public function listMyApplications($userId) 
    {
        $sql = "SELECT * FROM application WHERE userId = :userId";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute(['userId' => $userId]);
            $applications = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $application = new Application(
                $row['idApp'],
                $row['subDate'],
                $row['coverLetter'],
                $row['resume'],
                $row['xpLevel'],
                $row['appStatus'],
                $row['idJob'],
                $row['evaluation'],
            1);
                $applications[] = $application;
            }
            return $applications;
        } catch (Exception $e) {
            die('Error: '.$e->getMessage());
        }
    }

    public function getApplicationsPerDomain() {
        $db = config::getConnexion();
        $sql = "SELECT j.domaine AS domain, COUNT(a.idApp) AS count 
                FROM job j 
                JOIN application a ON j.idJob = a.idJob 
                GROUP BY j.domaine";
        
        try {
            $stmt = $db->query($sql);
            $applicationsPerDomain = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $applicationsPerDomain[$row['domain']] = $row['count'];
            }
            return $applicationsPerDomain;
        } catch (Exception $e) {
            echo 'Error: '.$e->getMessage();
            return [];
        }
    }
    public function updateApplicationStatus($appId, $newStatus): void
{
    $sql = "UPDATE application SET appStatus = :status WHERE idApp = :idApp";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'status' => $newStatus,
            'idApp' => $appId
        ]);
        echo "Application status updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

public function deleteApplication($appId): void
{
    $sql = "DELETE FROM application WHERE idApp = :idApp";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'idApp' => $appId
        ]);
        echo "Application deleted successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
public function updateUserApp(Application $application, $idApp): void
{
    $sql = "UPDATE application 
            SET 
                subDate = :subDate,
                coverLetter = :coverLetter,
                resume = :resume,
                xpLevel = :xpLevel,
                appStatus = :appStatus,
                evaluation = :evaluation
            WHERE 
                idApp = :idApp";
    
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute([
            'subDate' => $application->getSubDate(),
            'coverLetter' => $application->getCoverLetter(),
            'resume' => $application->getResume(),
            'xpLevel' => $application->getXpLevel(),
            'appStatus' => $application->getAppStatus(),
            'evaluation' => $application->getEvaluation(),
            'idApp' => $idApp
        ]);
        echo "Application updated successfully!";
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
public function getApplicationById($id)
{
    $sql = "SELECT * FROM application WHERE idApp = :id";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute(['id' => $id]); // Pass parameter as associative array
        $applicationData = $query->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
        
        // Check if an application with the given ID exists
        if (!$applicationData) {
            return null; // Or handle the case accordingly
        }

        // Create an Application object with the retrieved data
        $application = new Application(
            $applicationData['idApp'],
            $applicationData['subDate'],
            $applicationData['coverLetter'],
            $applicationData['resume'],
            (int) $applicationData['xpLevel'], // Convert xpLevel to integer
            $applicationData['appStatus'],
            (int) $applicationData['idJob'], // Convert jobId to integer
            $applicationData['evaluation'],1
        );

        return $application;
    } catch (Exception $e) {
        // Handle exceptions (e.g., database errors)
        die('Error: ' . $e->getMessage());
    }
}

    
    
}



?>