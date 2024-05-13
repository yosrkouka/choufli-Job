<?php
class Application
{
    private string $idApp;
    private string $subDate;
    private string $coverLetter;
    private string $resume;
    private int $xpLevel;
    private string $appStatus;
    private int  $jobId;
    private string $evaluation;
private int $userId;
    public function __construct(string $idApp, string $subDate, string $coverLetter, string $resume, int $xpLevel, string $appStatus, int $jobId, string $evaluation,int $userId)
    {
        $this->idApp = $idApp;
        $this->subDate = $subDate;
        $this->coverLetter = $coverLetter;
        $this->resume = $resume;
        $this->xpLevel = $xpLevel;
        $this->appStatus = $appStatus;
        $this->jobId = $jobId;
        $this->evaluation = $evaluation;
        $this->userId=$userId;

    }
    public function setIdApp(string $idApp): void
    {
        $this->idApp = $idApp;
    }

    public function getIdApp(): string
    {
        return $this->idApp;
    }

    // Setter and Getter for $subDate
    public function setSubDate(string $subDate): void
    {
        $this->subDate = $subDate;
    }

    public function getSubDate(): string
    {
        return $this->subDate;
    }

    // Setter and Getter for $coverLetter
    public function setCoverLetter(string $coverLetter): void
    {
        $this->coverLetter = $coverLetter;
    }

    public function getCoverLetter(): string
    {
        return $this->coverLetter;
    }

    // Setter and Getter for $resume
    public function setResume(string $resume): void
    {
        $this->resume = $resume;
    }

    public function getResume(): string
    {
        return $this->resume;
    }

    // Setter and Getter for $xpLevel
    public function setXpLevel(int $xpLevel): void
    {
        $this->xpLevel = $xpLevel;
    }

    public function getXpLevel(): int
    {
        return $this->xpLevel;
    }

    // Setter and Getter for $appStatus
    public function setAppStatus(string $appStatus): void
    {
        $this->appStatus = $appStatus;
    }

    public function getAppStatus(): string
    {
        return $this->appStatus;
    }

    // Setter and Getter for $jobId
    public function setJobId(int $jobId): void
    {
        $this->jobId = $jobId;
    }

    public function getJobId(): int
    {
        return $this->jobId;
    }

    // Setter and Getter for $evaluation
    public function setEvaluation(string $evaluation): void
    {
        $this->evaluation = $evaluation;
    }

    public function getEvaluation(): string
    {
        return $this->evaluation;
    }



} 



?>