package com.vit.orders;

import jakarta.persistence.*;

@Entity
@Table(name="orders")
public class Order {
    @Id @GeneratedValue(strategy=GenerationType.IDENTITY)
    private Long id;
    @Column(name = "customer_name", nullable = false)
    private String customerName;
    @Column(name = "product_name", nullable = false)
    private String productName;
    @Column(nullable = false)
    private String status;
    @Column(nullable = false)
    private int quantity;
    @Column(name = "total_price", nullable = false)
    private double totalPrice;

    public Order(){}
    public Long getId(){return id;}
    public void setId(Long id){this.id=id;}
    public String getCustomerName(){return customerName;}public void setCustomerName(String s){this.customerName=s;}
    public String getProductName(){return productName;}public void setProductName(String s){this.productName=s;}
    public String getStatus(){return status;}public void setStatus(String s){this.status=s;}
    public int getQuantity(){return quantity;}public void setQuantity(int q){this.quantity=q;}
}
