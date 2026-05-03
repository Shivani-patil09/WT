package com.vit.bookstore;

import org.springframework.boot.CommandLineRunner;
import org.springframework.stereotype.Component;

@Component
public class DataLoader implements CommandLineRunner {
    private final BookRepository bookRepository;

    public DataLoader(BookRepository bookRepository) {
        this.bookRepository = bookRepository;
    }

    @Override
    public void run(String... args) {
        if (bookRepository.count() == 0) {
            Book first = new Book();
            first.setTitle("Clean Code");
            first.setAuthor("Robert C. Martin");
            first.setCategory("Programming");
            first.setPrice(499.0);

            Book second = new Book();
            second.setTitle("The Pragmatic Programmer");
            second.setAuthor("Andrew Hunt");
            second.setCategory("Software Engineering");
            second.setPrice(549.0);

            Book third = new Book();
            third.setTitle("Atomic Habits");
            third.setAuthor("James Clear");
            third.setCategory("Self-Help");
            third.setPrice(399.0);

            bookRepository.save(first);
            bookRepository.save(second);
            bookRepository.save(third);
        }
    }
}