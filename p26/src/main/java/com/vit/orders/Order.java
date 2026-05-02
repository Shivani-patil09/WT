package com.vit.orders;

import jakarta.persistence.*;

@Entity
@Table(name="orders")
public class Order {
    @Id @GeneratedValue(strategy=GenerationType.IDENTITY)
    private Long id;
    private String customerName, product, status;
    private int quantity;
    private double totalPrice;

    public Order(){}
    public Long getId(){return id;}
    public String getCustomerName(){return customerName;}public void setCustomerName(String s){this.customerName=s;}
    public String getProduct(){return product;}public void setProduct(String s){this.product=s;}
    public String getStatus(){return status;}public void setStatus(String s){this.status=s;}
    public int getQuantity(){return quantity;}public void setQuantity(int q){this.quantity=q;}
    public double getTotalPrice(){return totalPrice;}public void setTotalPrice(double p){this.totalPrice=p;}
}
