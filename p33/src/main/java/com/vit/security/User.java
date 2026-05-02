package com.vit.security;

import jakarta.persistence.*;
import java.time.LocalDateTime;

@Entity
@Table(name="users")
public class User {
    @Id @GeneratedValue(strategy=GenerationType.IDENTITY)
    private Long id;
    private String username, password;
    private int failedAttempts = 0;
    private boolean locked = false;
    private LocalDateTime lockTime;

    public User(){}
    public Long getId(){return id;}
    public String getUsername(){return username;}public void setUsername(String u){this.username=u;}
    public String getPassword(){return password;}public void setPassword(String p){this.password=p;}
    public int getFailedAttempts(){return failedAttempts;}public void setFailedAttempts(int f){this.failedAttempts=f;}
    public boolean isLocked(){return locked;}public void setLocked(boolean l){this.locked=l;}
    public LocalDateTime getLockTime(){return lockTime;}public void setLockTime(LocalDateTime t){this.lockTime=t;}
}
