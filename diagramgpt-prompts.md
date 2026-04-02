# DiagramGPT Prompts For Nisarge Project

## Base Prompt

Paste this once before any diagram if DiagramGPT needs project context.

```text
Create a clean professional software diagram for a Laravel e-commerce/CMS website named Nisarge. The system has:
- Laravel backend with Blade views
- MySQL database
- Admin panel under /admin
- Auth system with login, register, password reset, Google OAuth
- User-facing website with home, about, contact, gallery, service, video, blog, products, product detail, search, cart, wishlist, checkout, payment success/failed, warranty check, terms, profile, my orders
- Payment flow uses demo Razorpay-style order creation and payment verification
- Order, order_items, payment, cart, wishlist, user, product, category, menu, menu_item, header, footer, hero_section, contact, setting tables
- PDF generation for invoice, warranty card, and delivery challan
- Dynamic CMS content for headers, footers, hero sections, menus, menu items
Use clear labels, arrows, grouped modules, and readable layout.
```

## 0. Full Website Overview

```text
Create a high-level system overview diagram for the Nisarge Laravel website. Show Public Website, User Account Area, Admin Panel, Authentication, Product Catalog, Cart/Wishlist, Checkout/Payment, Orders, PDF Documents, CMS Content, and MySQL Database. Show how all major modules connect.
```

## 1. Tech Stack Diagram

```text
Create a tech stack architecture diagram for the Nisarge project. Show Browser, Blade frontend, Laravel routes/controllers, Eloquent models, MySQL database, session storage, authentication layer, DomPDF service, Google OAuth integration, and Razorpay-style payment flow.
```

## 2. Route Map Diagram

```text
Create a route map diagram for the Nisarge Laravel app. Group routes into Public/User pages, Auth routes, Payment routes, Profile routes, Cart routes, Wishlist routes, Checkout routes, Invoice routes, Admin routes, and dynamic slug routes.
```

## 3. Public Website Sitemap

```text
Create a public website sitemap diagram for Nisarge. Include Home, About, Contact, Gallery, Service, Video, Blog, Blog Detail, Products, Product Detail, Search, Warranty, Terms and Conditions, Login, Register, Google Login, and dynamic header/footer pages.
```

## 4. User Journey Diagram

```text
Create a user journey diagram for Nisarge showing a normal customer flow: login/register, browse home, view products, open product detail, add to cart or wishlist, checkout, make payment, see success page, download invoice, check order history, and verify warranty.
```

## 5. Admin Panel Sitemap

```text
Create an admin panel sitemap diagram for Nisarge. Include Dashboard, Setup, Menus, Menu Items, Hero Sections, Headers, Footers, Contacts, Products, Categories, Payments, Orders, Settings, Profile, Invoice PDF, Warranty PDF, and Challan PDF.
```

## 6. Authentication Flow

```text
Create an authentication flowchart for Nisarge. Include Register, Login, Logout, Forgot Password, Reset Password, Email Verification, Confirm Password, role-based access, and redirect behavior for admin and normal users.
```

## 7. Google OAuth Flow

```text
Create a Google OAuth login sequence diagram for Nisarge. Show user clicking Google login, redirect to Google, callback handling, user lookup or creation using google_id, login session creation, and redirect back into the website.
```

## 8. Role-Based Access Diagram

```text
Create a role-based access control diagram for Nisarge. Show guest, authenticated user, and admin roles. Indicate which routes each role can access and show that admin cannot access user product pages and user-only features require authentication.
```

## 9. Homepage Composition

```text
Create a page composition diagram for the Nisarge home page. Show Hero Sections loaded from CMS, navigation menu, featured content blocks, footer content, and data retrieval from hero_sections and footers.
```

## 10. About Page Diagram

```text
Create a content diagram for the About page in Nisarge. Show header content by slug 'about-us', footer content by slug, static Blade page rendering, and user-facing page output.
```

## 11. Contact Page and Inquiry Submission

```text
Create a flowchart for the Nisarge contact page. Show contact page loading header/footer, user filling contact form, validation, saving to contacts table, storing IP address and user agent, and success response for normal or AJAX request.
```

## 12. Gallery Page Diagram

```text
Create a page structure diagram for the Nisarge gallery page. Show header and footer loaded dynamically, gallery content rendered in Blade, and relationship to CMS-driven page decoration.
```

## 13. Service Page Diagram

```text
Create a page diagram for the Nisarge service page. Show header content lookup, Blade rendering, and relationship to support/service information.
```

## 14. Video Page Diagram

```text
Create a page diagram for the Nisarge video page. Show video page rendering, footer loading, and user content delivery flow.
```

## 15. Blog and Blog Detail Diagram

```text
Create a content flow diagram for the Nisarge blog module. Show blog listing page, blog detail page using in-controller static blog data, blog ID selection, header lookup, and final page rendering.
```

## 16. Product Catalog Overview

```text
Create a product catalog architecture diagram for Nisarge. Show products table, active product filtering, sort by position, products listing page, product detail page, search page, and admin product management as the source of product data.
```

## 17. Product Detail Page

```text
Create a page flow diagram for Nisarge product detail. Show product lookup by slug, active status check, header/footer lookup for 'product-detail', and actions available from the page such as add to cart, wishlist, and checkout.
```

## 18. Product Search Flow

```text
Create a search flowchart for Nisarge product search. Show user entering query, controller searching title and description with LIKE filters, active product filtering, result ordering by position, and rendering of search results page.
```

## 19. Category Management Diagram

```text
Create a category management diagram for Nisarge. Show categories table, admin CRUD operations, active/inactive status, soft deletes, restore flow, and relationship from category to products.
```

## 20. Menu and Navigation CMS

```text
Create a CMS navigation diagram for Nisarge. Show menus and menu_items tables, menu to many menu items relationship, sort order, active flags, soft deletes, restore process, and how navigation is rendered on the frontend.
```

## 21. Header CMS Flow

```text
Create a CMS diagram for headers in Nisarge. Show headers table with title, subtitle, description, image, slug, status, soft delete, restore, and how pages fetch active header content by slug.
```

## 22. Footer CMS Flow

```text
Create a CMS diagram for footers in Nisarge. Show footers table with title, description, slug, links JSON, status, soft delete, restore, and how pages fetch active footer content by slug.
```

## 23. Hero Section CMS

```text
Create a CMS diagram for hero sections in Nisarge. Show hero_sections table with title, subtitle, description, image, gradient class, links JSON, position, status, soft delete, and homepage rendering order.
```

## 24. Dynamic Page Resolution

```text
Create a route resolution flowchart for dynamic slug pages in Nisarge. Show request to unknown slug, system checking active headers by slug, then active footers by slug, then rendering dynamic pages or returning 404.
```

## 25. Cart Flow for Logged-In Users

```text
Create a cart workflow diagram for authenticated users in Nisarge. Show adding product to cart, checking existing cart row, incrementing quantity, viewing cart, updating quantity, deleting item, and calculating total from product price x quantity.
```

## 26. Cart Flow for Guest Users

```text
Create a guest cart diagram for Nisarge. Show guest adding product to session-based cart, storing product_id and quantity in session, cart page rebuilding items from session plus products table, and moving toward checkout.
```

## 27. Wishlist Flow

```text
Create a wishlist workflow diagram for Nisarge. Show authenticated user opening wishlist, toggling product in wishlist, adding if absent, deleting if already present, and viewing saved products linked to the products table.
```

## 28. Checkout from Single Product

```text
Create a checkout flowchart for direct product checkout in Nisarge. Show user clicking checkout on one product, checkout/product/{id} route, loading product data, showing checkout form, then proceeding to payment creation.
```

## 29. Checkout from Cart

```text
Create a checkout flowchart for cart checkout in Nisarge. Show logged-in cart retrieval from database, guest cart retrieval from session, total calculation, empty cart redirect logic, checkout page rendering, and move to payment.
```

## 30. Payment Order Creation Flow

```text
Create a payment order creation sequence diagram for Nisarge. Show checkout form submission, validation of name/email/contact/address/payment_method, product or cart amount calculation, demo Razorpay-style order ID creation, and JSON response with id, amount, currency, success.
```

## 31. Payment Verification and Order Creation

```text
Create a detailed sequence diagram for payment verification in Nisarge. Show payment callback, optional demo payment fields, collection of cart items or single product, total amount calculation, order creation, order_items creation, legacy payment record creation, session storage of last_contact, and success response.
```

## 32. Payment Success and Failed Pages

```text
Create a post-payment flow diagram for Nisarge. Show payment success route locating latest order by user_id or last_contact session, rendering payment success page, and payment failed route rendering failed page.
```

## 33. Order Data Model Flow

```text
Create an order lifecycle diagram for Nisarge. Show Order, OrderItem, Payment, User, and Product relationships. Include order statuses pending/completed/failed/refunded and shipping statuses processing/shipped/out_for_delivery/delivered.
```

## 34. My Orders Page

```text
Create a user order history diagram for Nisarge. Show authenticated user requesting my-orders, loading user orders with items and products, sorting latest first, and rendering order history page.
```

## 35. Invoice Download Flow

```text
Create an invoice generation flowchart for Nisarge. Show authorized user/admin requesting invoice download, loading order and products, locating payment by razorpay_order_id, preparing invoice metadata, rendering DomPDF template, and downloading PDF file.
```

## 36. Admin PDF Generation Suite

```text
Create an admin PDF generation diagram for Nisarge. Show admin downloading invoice PDF, warranty PDF, and delivery challan PDF from an order. Include order loading with items/product/payment, PDF template rendering, file naming rules, and download response.
```

## 37. Warranty Verification Flow

```text
Create a warranty verification flowchart for Nisarge. Show user entering invoice number and contact number, invoice ID extraction from formats like INV-000001, order lookup, phone normalization, match check against order or payment contact, warranty period calculation from product warranty_months, expiry check, and final active/expired result.
```

## 38. Profile Management Diagram

```text
Create a profile management diagram for Nisarge. Show authenticated user profile edit, profile update, password update, and account deletion flows under Laravel auth/profile system.
```

## 39. Contact Management in Admin

```text
Create an admin contact management diagram for Nisarge. Show contacts table, unread/read records, latest ordering, viewing submitted contact messages, soft delete behavior, and restore action.
```

## 40. Product Management in Admin

```text
Create an admin product CRUD diagram for Nisarge. Show create, update, list, soft delete, restore, active/inactive status, price, model_no, warranty_months, slug generation, content/features/specs storage, and how frontend product pages consume this data.
```

## 41. Payment Management in Admin

```text
Create an admin payment management diagram for Nisarge. Show payment listing, filtering by status, search by payment ID/email/product, soft delete and restore, payment detail view, status update, and total statistics.
```

## 42. Order Management in Admin

```text
Create an admin order management flowchart for Nisarge. Show all orders, pending, completed, failed, refunded views, search filters, order statistics, order status update, refund action, and synchronization of order status with payment status.
```

## 43. Shipping Status Update Flow

```text
Create a shipping management flowchart for Nisarge. Show admin updating shipping_status and current_location through payment/order management, saving to orders table, and exposing shipment progress for operational tracking.
```

## 44. Settings Management Diagram

```text
Create a settings administration diagram for Nisarge. Show admin updating WhatsApp API key, WhatsApp phone, and mail password, saving them into settings table, updating .env file, and using those values for external communication services.
```

## 45. Database ER Diagram

```text
Create a database ER diagram for Nisarge. Include users, products, categories, carts, wishlists, orders, order_items, payments, contacts, menus, menu_items, headers, footers, hero_sections, settings. Show primary keys, foreign keys, one-to-many relationships, soft delete entities, and important columns like status, slug, price, warranty_months, links JSON.
```

## 46. MVC Architecture Diagram

```text
Create an MVC architecture diagram for Nisarge. Show routes calling controllers, controllers using models, models reading/writing MySQL, controllers returning Blade views, and services like PdfGeneratorService supporting document generation.
```

## 47. Middleware and Security Diagram

```text
Create a middleware/security diagram for Nisarge. Show auth middleware, guest middleware, signed and throttle middleware for email verification, authorization checks for admin-only actions, order ownership checks for invoice download, and 403/404 handling.
```

## 48. Complete Data Flow Diagram

```text
Create a complete data flow diagram for Nisarge. Start from user visit, login, content loading, product browsing, cart/wishlist, checkout, payment verification, order creation, PDF generation, warranty verification, and admin maintenance of data.
```

## 49. End-to-End Whole Project Master Diagram

```text
Create a master end-to-end architecture diagram for the entire Nisarge website. Combine public pages, user account features, admin CMS, authentication, product/order/payment modules, PDF generation, warranty lookup, dynamic headers/footers, and MySQL schema into one complete project coverage diagram. Use grouped sections and clear arrows so it can be used as the final full-project presentation diagram.
```
