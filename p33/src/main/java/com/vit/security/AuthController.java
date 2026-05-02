package com.vit.security;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.web.bind.annotation.*;
import java.time.LocalDateTime;
import java.util.Map;

@RestController
@RequestMapping("/api/auth")
public class AuthController {

    static final int MAX_ATTEMPTS = 3;
    static final int LOCK_MINUTES = 5;

    @Autowired UserRepository repo;
    BCryptPasswordEncoder encoder = new BCryptPasswordEncoder();

    @PostMapping("/register")
    public Map<String, String> register(@RequestBody User user) {
        user.setPassword(encoder.encode(user.getPassword()));
        repo.save(user);
        return Map.of("message", "Registered successfully");
    }

    @PostMapping("/login")
    public Map<String, String> login(@RequestBody User req) {
        return repo.findByUsername(req.getUsername()).map(u -> {
            if (u.isLocked()) {
                long elapsed = java.time.Duration.between(u.getLockTime(), LocalDateTime.now()).toMinutes();
                if (elapsed < LOCK_MINUTES)
                    return Map.of("result", "Account locked. Try after " + (LOCK_MINUTES - elapsed) + " min.");
                u.setLocked(false); u.setFailedAttempts(0); repo.save(u);
            }
            if (encoder.matches(req.getPassword(), u.getPassword())) {
                u.setFailedAttempts(0); repo.save(u);
                return Map.of("result", "Login successful");
            } else {
                int attempts = u.getFailedAttempts() + 1;
                u.setFailedAttempts(attempts);
                if (attempts >= MAX_ATTEMPTS) { u.setLocked(true); u.setLockTime(LocalDateTime.now()); }
                repo.save(u);
                return Map.of("result", "Invalid password. Attempt " + attempts + "/" + MAX_ATTEMPTS);
            }
        }).orElse(Map.of("result", "User not found"));
    }
}
