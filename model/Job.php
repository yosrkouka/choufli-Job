<?php
class Job
{
    private int $idJob;
    private string $fIMG;
    private string $email;
    private string $title;
    private float $salary;
    private string $location;
    private string $domaine;
    private string $type;
    private string $description;
    private int $idCompany;
    private string $status;
    private string $publish;
    private string $deadline;

    public function __construct(int $idJob, string $fIMG,string $email, string $title, float $salary, string $location, string $domaine, string $type, string $description, int $idCompany, string $status, string $publish,string $deadline)
    {
        $this->idJob = $idJob;
        $this->fIMG = $fIMG;
        $this->email=$email;
        $this->title = $title;
        $this->salary = $salary;
        $this->location = $location;
        $this->domaine = $domaine;
        $this->type = $type;
        $this->description = $description;
        $this->idCompany = $idCompany;
        $this->status= $status;
        $this->publish= date('Y-m-d'); 
        $this->deadline = $deadline;
    }

    // Setters
    public function setIdJob(int $idJob): void
    {
        $this->idJob = $idJob;
    }

    public function setFIMG(string $fIMG): void
    {
        $this->fIMG = $fIMG;
    }
    public  function setEmail(string $email) :void
    {
        $this->email= $email ;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setSalary(float $salary): void
    {
        $this->salary = $salary;
    }

    public function setLocation(string $location): void
    {
        $this->location = $location;
    }

    public function setDomaine(string $domaine): void
    {
        $this->domaine = $domaine;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setIdCompany(int $idCompany): void
    {
        $this->idCompany = $idCompany;
    }
    public function setStatus(string  $status): void
    {
        $this->status=$status;
    }

    // Getters
    public function getIdJob(): int
    {
        return $this->idJob;
    }

    public function getFIMG(): string
    {
        return $this->fIMG;
    }
    public  function getEmail() : string
    {
        return $this->email;
    }
    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function getDomaine(): string
    {
        return $this->domaine;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getIdCompany(): int
    {
        return $this->idCompany;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getDeadline(): string {
        return $this->deadline;
    }

    public function setDeadline(string $deadline): void {
        $this->deadline = $deadline;
    }

    // Getters and setters for publish
    public function getPublish(): string {
        return $this->publish;
    }

    public function setPublish(string $publish): void {
        $this->publish = $publish;
    }
}


?>
