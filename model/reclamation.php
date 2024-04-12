<?php
class Complaint
{
    private string $idrec;
    private string $userId;
    private string $subject;
    private string $description;
    private string $status;
    private string $date;

    public function __construct(string $idrec, string $userId, string $subject, string $description, string $status , string $date)
    {
        $this->id = $idrec;
        $this->userId = $userId;
        $this->subject = $subject;
        $this->description = $description;
        $this->status = $status;
        $this->date = $date;
    }

    // Setter and Getter for $id
    public function setIdrec(string $idrec): void
    {
        $this->id = $idrec;
    }

    public function getIdrec(): string
    {
        return $this->idrec;
    }

    // Setter and Getter for $userId
    public function setUserid(string $userId): void
    {
        $this->userId = $userId;
    }

    public function getUserid(): string
    {
        return $this->userId;
    }

    // Setter and Getter for $subject
    public function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }
    public function getDate(): string
    {
        return $this->date;
    }

    // Setter and Getter for $description
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    // Setter and Getter for $status
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    public function setdate(string $date): void
    {
        $this->date = $date;
    }
}
?>