package com.vit.security;

import jakarta.persistence.*;

@Entity
@Table(name="users")
public class User {
    @Id @GeneratedValue(strategy=GenerationType.IDENTITY)
    private Long id;
    private String username, password;

    public User(){}
    public Long getId(){return id;}
    public String getUsername(){return username;}public void setUsername(String u){this.username=u;}
    public String getPassword(){return password;}public void setPassword(String p){this.password=p;}
}
