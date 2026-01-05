# Implementation Plan

## Overview

This plan outlines the implementation of product review functionality, GIG logistics integration in the admin dashboard, and currency display standardization across the Megcart e-commerce platform.

## Current Codebase Analysis

The existing Laravel e-commerce application has:

-   Product, Order, OrderItem, and Rating models with proper relationships
-   GIG logistics infrastructure (OrderLogistics model, GigApiClient, GigAuthService)
-   Admin dashboard with order management functionality
-   User profile system with order history
-   Mixed currency display (some Naira, some dollar symbols)

## Types

### Review System Types

-   **Rating Model**: Existing model with order_item_id, product_id, user_id, score, comment
-   **Review DTO**: New data transfer object for review operations
-   **Review Request**: Form request validation for review creation/editing

### GIG Logistics Types

-   **OrderLogistics**: Existing model with comprehensive tracking fields
-   **GigApiClient**: Abstract base class for GIG API operations
-   **GigAuthService**: Authentication service for GIG API

### Currency Types

-   **Currency Display**: Standardized Naira (₦) format across all views

## Files

### New Files to Create:

1. `app/Http/Controllers/ReviewController.php` - Review CRUD operations
2. `app/Http/Requests/ReviewRequest.php` - Review form validation
3. `app/Services/ReviewService.php` - Review business logic
4. `resources/views/app/item/reviews/` - Review-related views
5. `resources/views/app/dash/logistics/` - Admin logistics views
6. `app/Services/Gig/GigOrderService.php` - GIG order operations

### Existing Files to Modify:

1. `resources/views/app/item/my-orders/detail.blade.php` - Add review section
2. `resources/views/app/profile/overview.blade.php` - Add reviews section
3. `resources/views/app/dash/order/show.blade.php` - Add GIG tracking info
4. `app/Http/Controllers/Dash/OrderController.php` - Add logistics methods
5. `routes/web.php` - Add review and logistics routes
6. `app/Models/Rating.php` - Add business logic methods
7. All currency display views - Standardize to Naira (₦)

### Configuration Updates:

1. Add review-related configuration to `config/app.php`
2. Add GIG logistics configuration to `config/services.php`

## Functions

### New Functions:

1. `ReviewController@create()` - Show review form
2. `ReviewController@store()` - Store new review
3. `ReviewController@edit()` - Show edit form
4. `ReviewController@update()` - Update existing review
5. `ReviewService::canReview()` - Check if user can review product
6. `GigOrderService::initiatePickup()` - Manual pickup request
7. `OrderController@showLogistics()` - Admin logistics view

### Modified Functions:

1. `OrderController@detail()` - Add review data loading
2. `ProfileController@overview()` - Add reviews data
3. `OrderController@show()` - Add GIG tracking data

## Classes

### New Classes:

1. `ReviewController` - Handles review operations
2. `ReviewService` - Business logic for reviews
3. `GigOrderService` - GIG order operations
4. `ReviewRequest` - Form request validation

### Modified Classes:

1. `Rating` - Add review business logic methods
2. `OrderController` - Add logistics integration
3. `Order` - Add review-related methods

## Dependencies

-   No new external dependencies required
-   Existing dependencies: Laravel framework, Guzzle HTTP client

## Testing

### Test Strategy:

1. Unit tests for review business logic
2. Integration tests for review workflow
3. Feature tests for GIG logistics operations
4. UI tests for currency display consistency

## Implementation Order

1. **Review Functionality** (Highest user impact)

    - Create ReviewController and related classes
    - Add review routes
    - Implement review forms and views
    - Integrate with order detail page
    - Add reviews section to user profile

2. **GIG Logistics Admin Integration**

    - Enhance admin order views with GIG tracking
    - Create dedicated logistics dashboard
    - Implement manual GIG operation triggers
    - Add bulk logistics operations

3. **Currency Standardization**
    - Global search/replace for currency symbols
    - Update all views to use Naira (₦) consistently
    - Test currency display across all pages

## Technical Notes

-   Reviews only allowed for delivered orders (order_status_id = 'Delivered')
-   GIG logistics integration uses existing OrderLogistics model
-   Currency already partially implemented as Naira, needs consistency
-   All changes follow Laravel conventions and existing code patterns
