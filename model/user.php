<?php
class User{ 
    private int $id;
    private string $name;
    private string $surname;
    private string $email;
    private string $dateOfBirth;
   private string $password;
    private string $role;
    private string $domain;
    private string $region;
    private string $skills;
    private string $jobType;
    private string $experience;
    private string $about;
    private string $address;
    private string $companyName;
    private string $description;
    private string $website;
    private string $facebook;
    private string $twitter;
    private string $linkedin;
    private string $portfolio;
    private string $logo;
    private string $status;

    public function __construct(int $id, string $name, string $surname, string $email, string $dateOfBirth, string $password,
                                string $role, string $domain, string $region, string $skills, string $jobType, string $experience,
                                string $about, string $address, string $companyName, string $description, string $website,
                                string $facebook, string $twitter, string $linkedin, string $portfolio, string $logo,string $status) {
        $this->id = $id;
        $this->name = $name;
        $this->surname = $surname;
        $this->email = $email;
        $this->dateOfBirth = $dateOfBirth;
        $this->password = $password;
        $this->role = $role;
        $this->domain = $domain;
        $this->region = $region;
        $this->skills = $skills;
        $this->jobType = $jobType;
        $this->experience = $experience;
        $this->about = $about;
        $this->address = $address;
        $this->companyName = $companyName;
        $this->description = $description;
        $this->website = $website;
        $this->facebook = $facebook;
        $this->twitter = $twitter;
        $this->linkedin = $linkedin;
        $this->portfolio = $portfolio;
        $this->logo = $logo;
        $this->status = $status;
    }

    public function getstatus(): string {
        return $this->status;}
        
        public function setStatus(string  $status): void
        {
            $this->status=$status;
        }
    public function getId(): int {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getSurname(): string {
        return $this->surname;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getDateOfBirth(): string {
        return $this->dateOfBirth;
    }
    public function getPassword(): string {
        return $this->password;
    }
    public function getRole(): string {
        return $this->role;
    }
    public function getDomain(): string {
        return $this->domain;
    }
    public function getRegion(): string {
        return $this->region;
    }
    public function getSkills(): string {
        return $this->skills;
    }
    public function getJobType(): string {
        return $this->jobType;
    }
    public function getExperience(): string {
        return $this->experience;
    }
    public function getAbout(): string {
        return $this->about;
    }
    public function getAddress(): string {
        return $this->address;
    }
    public function getCompanyName(): string {
        return $this->companyName;
    }
    public function getDescription(): string {
        return $this->description;
    }
    public function getWebsite(): string {
        return $this->website;
    }
    public function getFacebook(): string {
        return $this->facebook;
    }
    public function getTwitter(): string {
        return $this->twitter;
    }
    public function getLinkedin(): string {
        return $this->linkedin;
    }
    public function getPortfolio(): string {
        return $this->portfolio;
    }
    public function getLogo(): string {
        return $this->logo;
    }

    
}
?>
