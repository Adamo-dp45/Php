<?php

namespace App\Auth\Entity;

use App\Permission\UserInterface;
use DateTime;

class User implements UserInterface // 'UserInterface' à cause de mon système de permission
{
    private $id;
    private $username;
    private $email;
    private $password;
    private $avatar;
    private $bio;
    private $role;
    private $sign_token;
    private $sign_at;
    private $reset_token;
    private $reset_at;
    private $new_email;
    private $message_at;
    private $delete_at;
    private $locked_until;
    private $chang_mail;

    const ROLE = [
        1 => 'USER',
        2 => 'ADMIN'
    ];

    public function getId(): ?int
    {
        return $this->id;
    } 

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    } 

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    } 

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function getAvatarURL(): ?string
    {
        if(empty($this->getAvatar())) {
            return 'images/placeholder.png';
        }
        return 'uploads/users/' . $this->id . DIRECTORY_SEPARATOR . $this->avatar;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(string $bio): self
    {
        $this->bio = $bio;
        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function getSignToken(): ?string
    {
        return $this->sign_token;
    }

    public function setSignToken(string $sign_token): self
    {
        $this->sign_token = $sign_token;
        return $this;
    }

    public function getSignAt(): DateTime
    {
        return new DateTime($this->sign_at);
    }

    public function getResetToken(): ?string
    {
        return $this->reset_token;
    }

    public function setResetToken(string $reset_token): self
    {
        $this->reset_token = $reset_token;
        return $this;
    }

    public function getResetAt(): DateTime
    {
        return new DateTime($this->reset_at);
    }

    public function setResetAt($reset_at)
    {
        $this->reset_at = $reset_at;
        return $this;
    }

    public function getChangMail(): ?string
    {
        return $this->chang_mail;
    }

    public function setChangMail(string $chang_mail): self
    {
        $this->chang_mail = $chang_mail;
        return $this;
    }

    public function getNewEmail(): string
    {
        return $this->new_email;
    }

    public function setNewEmail(string $new_email): self
    {
        $this->new_email = $new_email;
        return $this;
    }

    public function getMessageAt(): string
    {
        return $this->message_at;
    }

    public function setMessageAt(string $message_at): self
    {
        $this->message_at = $message_at;
        return $this;
    }

    public function getDeleteAt(): string
    {
        return $this->delete_at;
    }

    public function setDeleteAt(string $delete_at): self
    {
        $this->delete_at = $delete_at;
        return $this;
    }

    public function getLockedUntil(): ?string
    {
        return $this->locked_until;
    }

    public function setLockedUntil(string $locked_until): self
    {
        $this->locked_until = $locked_until;
        return $this;
    }

}