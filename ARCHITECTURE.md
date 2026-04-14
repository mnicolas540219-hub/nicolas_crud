# SYSTEM ARCHITECTURE & WORKFLOW

## Application Flow Diagram

```
┌────────────────────────────────────────────────────────────────┐
│                    RICE SELLING SYSTEM                         │
└────────────────────────────────────────────────────────────────┘

                          PUBLIC PAGES
                               │
                    ┌──────────┴──────────┐
                    │                     │
              [LOGIN PAGE]          [REGISTER PAGE]
                    │                     │
                    └──────────┬──────────┘
                               │
                        [Authentication]
                               │
├──────────────────────────────────────────────────────────────────┤
                          AUTHENTICATED AREA
├──────────────────────────────────────────────────────────────────┤
                               │
                         [DASHBOARD]
                               │
                    ┌──────────┼──────────┐
                    │          │          │
              [RICE MGMT]  [ORDERS]  [PAYMENTS]
              
┌─────────────────────────────────────────────────────────────────┐
│ RICE MANAGEMENT                                                 │
│ ├─ List all rice products (index)                               │
│ ├─ Add new rice product (create)                                │
│ ├─ Edit rice details (edit)                                     │
│ └─ Delete rice product (destroy)                                │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ ORDER MANAGEMENT                                                │
│ ├─ List all orders (index)                                      │
│ ├─ Create new order (create)                                    │
│ │  ├─ Select rice product                                       │
│ │  ├─ Input quantity (kg)                                       │
│ │  ├─ Validate stock availability                              │
│ │  ├─ Auto-calculate total (price × qty)                        │
│ │  └─ Deduct stock from inventory                               │
│ ├─ View order details (show)                                    │
│ └─ Delete order (destroy)                                       │
│    └─ Restore stock to inventory                                │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ PAYMENT MANAGEMENT                                              │
│ ├─ View payment history (index)                                 │
│ ├─ Process new payment (create)                                 │
│ │  ├─ Verify order total                                        │
│ │  ├─ Validate payment amount matches order total              │
│ │  ├─ Select payment method                                     │
│ │  ├─ Create payment record                                     │
│ │  └─ Update order status → "completed"                         │
│ ├─ Edit payment (edit)                                          │
│ │  ├─ Update payment status                                     │
│ │  └─ Sync with order status                                    │
│ └─ Delete payment (destroy)                                     │
│    └─ Revert order status → "pending"                           │
└─────────────────────────────────────────────────────────────────┘
```

---

## Database Relationships

```
┌────────────────┐
│   USERS        │
├────────────────┤
│ id (PK)        │
│ name           │
│ email          │
│ password       │
│ timestamps     │
└────────┬───────┘
         │
         │ hasMany
         │
         ▼
┌────────────────┐
│   ORDERS       │
├────────────────┤         ┌────────────────┐
│ id (PK)        │         │   RICES        │
│ user_id (FK)   ├────────→├────────────────┤
│ rice_id (FK)   │ belongs │ id (PK)        │
│ quantity_kg    │ to      │ name           │
│ price_per_kg   │         │ description    │
│ total_amount   │         │ price_per_kg   │
│ status         │         │ stock_qty      │
│ timestamps     │         │ timestamps     │
└────────┬───────┘         └────────────────┘
         │
         │ hasOne
         │
         ▼
┌────────────────┐
│   PAYMENTS     │
├────────────────┤
│ id (PK)        │
│ order_id (FK)  │
│ amount         │
│ status         │
│ method         │
│ notes          │
│ timestamps     │
└────────────────┘
```

---

## Order Lifecycle

```
USER CREATES ORDER
       │
       ▼
CHECK STOCK AVAILABLE?
       │
    ┌──┴──┐
    │     │
   NO    YES
   │      │
   │      ▼
   │   CALCULATE TOTAL
   │   (qty × price)
   │      │
   │      ▼
   │   DEDUCT STOCK
   │   (rice.stock_qty - qty)
   │      │
   │      ▼
   │   CREATE ORDER
   │   (status: pending)
   │      │
   ▼      ▼
ERROR  SUCCESS
      │
      ▼
  ORDER CREATED
      │
      ▼
USER PROCESSES PAYMENT
      │
      ▼
  VERIFY AMOUNT
  (must match total)
      │
    ┌──┴──┐
    │     │
  FAIL  PASS
   │      │
   │      ▼
   │  CREATE PAYMENT
   │  (status: paid)
   │      │
   │      ▼
   │  UPDATE ORDER
   │  (status: completed)
   │      │
   ▼      ▼
ERROR  COMPLETE
```

---

## API Routes Summary

### Rice Routes (Resource)
```
GET    /rice                 → rice.index    (List)
GET    /rice/create          → rice.create   (Form)
POST   /rice                 → rice.store    (Create)
GET    /rice/{id}            → rice.show     (View)
GET    /rice/{id}/edit       → rice.edit     (Form)
PUT    /rice/{id}            → rice.update   (Update)
DELETE /rice/{id}            → rice.destroy  (Delete)
```

### Order Routes (Resource)
```
GET    /order                → order.index    (List)
GET    /order/create         → order.create   (Form)
POST   /order                → order.store    (Create)
GET    /order/{id}           → order.show     (View)
GET    /order/{id}/edit      → order.edit     (Form)
PUT    /order/{id}           → order.update   (Update)
DELETE /order/{id}           → order.destroy  (Delete)
```

### Payment Routes (Custom)
```
GET    /payment              → payment.index      (List)
GET    /payment/create/{order} → payment.create   (Form)
POST   /payment/{order}      → payment.store      (Create)
GET    /payment/{id}         → payment.show       (View)
GET    /payment/{id}/edit    → payment.edit       (Form)
PUT    /payment/{id}         → payment.update     (Update)
DELETE /payment/{id}         → payment.destroy    (Delete)
```

---

## Data Validation Rules

### Rice Validation
```
name:           required, string, max:255
description:    nullable, string
price_per_kg:   required, numeric, min:0.01
stock_quantity: required, integer, min:0
```

### Order Validation
```
rice_id:        required, exists:rices,id
quantity_kg:    required, integer, min:1
                → must not exceed available stock
```

### Payment Validation
```
amount:         required, numeric, min:0.01
                → must match order total exactly
payment_method: required, in:cash,card,bank_transfer
notes:          nullable, string
```

---

## Controller Methods Summary

### RiceController (6 methods)
- `index()` - Show all rice
- `create()` - Show create form
- `store()` - Save new rice
- `show()` - Show single rice
- `edit()` - Show edit form
- `update()` - Update rice
- `destroy()` - Delete rice

### OrderController (5 methods)
- `index()` - Show all orders
- `create()` - Show create form
- `store()` - Create order
- `show()` - Show order details
- `destroy()` - Delete order

### PaymentController (6 methods)
- `index()` - Show payment history
- `create()` - Show payment form
- `store()` - Process payment
- `edit()` - Show edit form
- `update()` - Update payment
- `destroy()` - Delete payment

---

## Key Business Logic

### Stock Management
```php
// When order created:
$rice->decrement('stock_quantity', $order->quantity_kg);

// When order deleted:
$order->rice->increment('stock_quantity', $order->quantity_kg);
```

### Total Calculation
```php
$total = $rice->price_per_kg * $quantity_kg;
// Example: 50.00 × 5 = 250.00
```

### Order Status
```
pending   → Waiting for payment
completed → Payment received
```

### Payment Status
```
paid   → Payment received
unpaid → Awaiting payment
```

---

## View Structure

```
layouts/
├── app.blade.php        ← Main layout with sidebar
├── guest.blade.php      ← Login/Register layout
└── navigation.blade.php ← Top navigation menu

rice/
├── index.blade.php      ← List with table
├── create.blade.php     ← Form for adding
└── edit.blade.php       ← Form for editing

order/
├── index.blade.php      ← List with table & status
├── create.blade.php     ← Form with auto-calc
└── show.blade.php       ← Details page

payment/
├── index.blade.php      ← History table
├── create.blade.php     ← Payment form
└── edit.blade.php       ← Status update form
```

---

## User Interaction Flow

```
LOGIN
  ↓
DASHBOARD
  ├── Option 1: Manage Rice
  │   ├→ View all rice
  │   ├→ Add new rice
  │   ├→ Edit rice
  │   └→ Delete rice
  │
  ├── Option 2: Manage Orders
  │   ├→ View all orders
  │   ├→ Create order
  │   │  ├→ Select rice
  │   │  ├→ Input quantity
  │   │  └→ Auto-calc total
  │   ├→ View order details
  │   └→ Delete order
  │
  └── Option 3: Manage Payments
      ├→ View payment history
      ├→ Process payment
      │  ├→ Verify amount
      │  ├→ Select method
      │  └→ Confirm
      ├→ Edit payment status
      └→ Delete payment

LOGOUT
```

---

## Security Features

✅ **Authentication**: Laravel Breeze
✅ **Authorization**: Middleware protection
✅ **Validation**: Server-side form validation
✅ **CSRF Protection**: CSRF tokens on forms
✅ **Hashing**: Password bcrypted
✅ **Error Handling**: Try-catch blocks
✅ **Sessions**: Secure session management
✅ **Database**: Foreign keys & constraints

---

## Performance Considerations

- ✅ Eager loading with `with()`
- ✅ Indexed database columns (FKs)
- ✅ Efficient queries in controllers
- ✅ Form validation prevents bad data
- ✅ Stock validation prevents overselling

---

**This architecture provides a simple, scalable foundation for the rice selling business system.**

All modules are independent yet interconnected for seamless operation.
