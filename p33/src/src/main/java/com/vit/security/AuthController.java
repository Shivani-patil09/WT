package com.vit.security;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.web.bind.annotation.*;
import java.util.Map;

@RestController
@RequestMapping("/api/auth")
public class AuthController {

    @Autowired UserRepository repo;
    BCryptPasswordEncoder encoder = new BCryptPasswordEncoder();

    @PostMapping("/register")
    public Map<String, String> register(@RequestBody User user) {
        user.setPassword(encoder.encode(user.getPassword()));
        repo.save(user);
        return Map.of("message", "User registered with encrypted password");
    }

    @PostMapping("/login")
    public Map<String, String> login(@RequestBody User req) {
        return repo.findByUsername(req.getUsername())
            .map(u -> encoder.matches(req.getPassword(), u.getPassword())
                ? Map.of("result", "Login successful")
                : Map.of("result", "Invalid password"))
            .orElse(Map.of("result", "User not found"));
    }
}
