package com.vit.bookstore;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

@Controller
public class BookController {
    @Autowired BookRepository repo;

    @GetMapping("/")
    public String home(Model m) { m.addAttribute("books", repo.findAll()); return "home"; }

    @GetMapping("/catalog")
    public String catalog(Model m) { m.addAttribute("books", repo.findAll()); return "catalog"; }

    @GetMapping("/register")
    public String registerForm(Model m) { m.addAttribute("book", new Book()); return "register"; }

    @PostMapping("/register")
    public String registerBook(@ModelAttribute Book book) { repo.save(book); return "redirect:/catalog"; }

    @GetMapping("/login")
    public String login() { return "login"; }
}
