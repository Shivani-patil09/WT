package com.vit.bookstore;

import jakarta.persistence.*;

@Entity
@Table(name="books")
public class Book {
    @Id @GeneratedValue(strategy=GenerationType.IDENTITY)
    private Long id;
    private String title, author, category;
    private double price;

    public Book(){}
    public Long getId(){return id;}
    public String getTitle(){return title;}public void setTitle(String t){this.title=t;}
    public String getAuthor(){return author;}public void setAuthor(String a){this.author=a;}
    public String getCategory(){return category;}public void setCategory(String c){this.category=c;}
    public double getPrice(){return price;}public void setPrice(double p){this.price=p;}
}
