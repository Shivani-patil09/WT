package com.vit.bookstore;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

@Controller
public class BookController {
    @Autowired BookRepository bookRepository;

    @GetMapping("/")
    public String home(Model model) {
        model.addAttribute("featuredBooks", bookRepository.findAll());
        return "home";
    }

    @GetMapping("/catalog")
    public String catalog(Model model) {
        model.addAttribute("books", bookRepository.findAll());
        return "catalog";
    }

    @GetMapping("/register")
    public String registerForm() {
        return "register";
    }

    @PostMapping("/register")
    public String registerBook(@ModelAttribute Book book) {
        bookRepository.save(book);
        return "redirect:/catalog";
    }

    @GetMapping("/login")
    public String login() {
        return "login";
    }
}
