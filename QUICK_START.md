# 🚀 Parkiran Sigma - Quick Start Guide

## System Overview
Complete zone-based parking management system with multi-role access (Admin, Petugas, Owner).

---

## 🔧 Installation & Setup

### 1. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 2. Database Setup
```bash
# Run migrations
php artisan migrate:fresh

# Optional: Seed test data
php artisan db:seed
```

### 3. Start Development Server
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (optional)
npm run dev
```

### 4. Access Application
- **URL:** http://localhost:8000
- **Default Route:** / → redirects to /dashboard

---

## 👥 User Roles & Access

### Admin Role
**Access:** Full system control
- Dashboard with overview statistics
- Zone management (create, read, update, delete)
- Vehicle type management
- Parking rate configuration (with member discounts)
- Member account management
- User role management
- Transaction reports & analytics
- Revenue tracking

**Navigation Path:** Login → Dashboard → Admin Menu Items

### Petugas Role (Parking Attendant)
**Access:** Vehicle entry/exit operations
- Dashboard (overview only)
- Vehicle entry/check-in interface
- Vehicle exit/check-out interface
- Automatic tariff calculation on exit
- Payment method recording

**Navigation Path:** Login → Dashboard → Entry/Exit Menu

### Owner Role
**Access:** Analytics & reporting
- Owner Dashboard
- Revenue statistics (total, monthly, weekly)
- Zone occupancy monitoring
- Recent transaction history
- Revenue trend tracking

**Navigation Path:** Login → Owner Dashboard

---

## 📝 Key Features

### 1. Zone Management
- **Create Zone:** Admin → Manajemen Zona → Add
- **Fields:** Nama Zona, Lokasi, Kapasitas (number of parking spaces)
- **Real-time:** Occupancy percentage updates as vehicles enter/exit
- **Monitoring:** View available spaces and current usage

### 2. Vehicle Types
- **Create Type:** Admin → Tipe Kendaraan → Add
- **Fields:** Nama Tipe (e.g., "Motor", "Mobil", "Truk")
- **Usage:** Used for tariff rate lookup

### 3. Parking Rates
- **Create Rate:** Admin → Tarif Parkir → Add
- **Fields:** 
  - Tipe Kendaraan (dropdown)
  - Harga per Jam (hourly rate in Rupiah)
  - Diskon Member (percentage, 0-100)
- **Auto-Calculation:** Final price = hourly_rate × hours × (1 - discount/100)

### 4. Member Management
- **Create Member:** Admin → Member → Add
- **Fields:**
  - Nama (member name)
  - Plat Nomor (vehicle plate)
  - Berlaku Hingga (expiration date)
- **Status:** Auto-marked as "Expired" if date has passed
- **Discount:** Automatic discount applied at exit if member is active

### 5. User Management
- **Create User:** Admin → Manajemen User → Add
- **Fields:**
  - Name
  - Email (must be unique)
  - Password (required on create, optional on edit)
  - Role (admin, petugas, owner)
- **Roles:** Determine menu items and feature access

### 6. Vehicle Entry (Petugas)
1. Navigate to: Petugas → Entry Parkir
2. Enter vehicle plate number
3. Select parking zone
4. System records: Plate, Zone, Entry time
5. Vehicle tracked as "sedang parkir" (currently parked)

### 7. Vehicle Exit (Petugas)
1. Navigate to: Petugas → Exit Parkir
2. Enter vehicle plate number
3. System calculates:
   - Duration (in hours, rounded up)
   - Check member status
   - Apply member discount if applicable
   - Calculate final fee
4. Select payment method
5. Record transaction

### 8. Reports & Analytics
- **Date Range Filter:** Select start and end dates
- **Vehicle Type Filter:** Filter by specific vehicle types
- **Zone Filter:** Filter by parking zone
- **Summary Statistics:**
  - Total transactions
  - Total revenue
  - Average duration
- **Transaction List:** Shows all parking transactions in period

### 9. Owner Dashboard
- **Revenue Cards:**
  - Total Revenue (all-time)
  - This Month Revenue
  - This Week Revenue
  - Total Transactions
- **Zone Occupancy:**
  - Progress bars for each zone
  - Shows current vehicles / total capacity
  - Percentage utilization
- **Recent Transactions:**
  - Latest 5 completed transactions
  - Shows plate, zone, entry time, exit time, fee

---

## 🔐 Security & Permissions

### Protected Routes (Require Authentication)
- All `/admin/*` routes require admin role + AdminOnly middleware
- All `/petugas/*` routes require authentication
- All `/owner/*` routes require authentication

### Role-Based Access
- **Admin:** Can access admin panel, create users, manage rates
- **Petugas:** Can only use entry/exit interface
- **Owner:** Can only view analytics dashboard

### Password Security
- Passwords hashed with bcrypt
- Password reset available via email
- Two-factor authentication available in settings

---

## 💡 Common Workflows

### Workflow 1: Setting Up New Parking Zone

1. **Create Vehicle Type** (if new type)
   - Admin → Tipe Kendaraan → Add
   - Example: "Sepeda Motor"

2. **Set Tariff Rates**
   - Admin → Tarif Parkir → Add
   - Select vehicle type
   - Set hourly rate (e.g., Rp 5,000)
   - Set member discount (e.g., 10%)

3. **Create Parking Zone**
   - Admin → Manajemen Zona → Add
   - Name: Zone A
   - Location: Building 1, Level 2
   - Capacity: 50 spaces

4. **Add Petugas Staff**
   - Admin → Manajemen User → Add
   - Role: petugas
   - Assign to zone (via petugas entry interface)

### Workflow 2: Processing Vehicle Entry

1. Petugas logs in → Dashboard
2. Clicks "Entry Parkir"
3. Scans/enters vehicle plate: B 1234 ABC
4. Selects zone: Zone A
5. System records: Entry time, Zone, Plate
6. Vehicle now "sedang parkir"

### Workflow 3: Processing Vehicle Exit & Payment

1. Petugas logs in → Dashboard
2. Clicks "Exit Parkir"
3. Scans/enters plate: B 1234 ABC
4. System calculates:
   - Entry: 08:00, Exit: 10:30 = 2.5 hours (rounded to 3 hours)
   - Rate for Motor: Rp 5,000/hour
   - Check if member (e.g., "Budi Santoso" - active member)
   - Base fee: 3 × Rp 5,000 = Rp 15,000
   - Discount: 10% = Rp 1,500
   - Final fee: Rp 13,500
5. Select payment method: Cash, Card, etc.
6. Record transaction
7. Vehicle status → "tidak parkir" (not parked)

### Workflow 4: Monitoring Revenue (Owner)

1. Owner logs in → Redirects to Owner Dashboard
2. Views revenue cards:
   - Total: Rp 2,500,000
   - This Month: Rp 800,000
   - This Week: Rp 180,000
3. Sees zone occupancy:
   - Zone A: 45/50 spaces (90%)
   - Zone B: 32/40 spaces (80%)
4. Reviews recent transactions table
5. Identifies peak times and revenue trends

---

## 🛠️ Troubleshooting

### Issue: "401 Unauthorized" on admin routes
**Solution:** Login and ensure user role is "admin"

### Issue: "Maximum execution time exceeded"
**Solution:** This was fixed in previous update. Sidebar structure corrected.

### Issue: Member discount not applying
**Solution:** Check member berlaku_hingga (expiration date). Must be >= today's date.

### Issue: Duration always rounded up to hours
**Reason:** Intentional business logic (e.g., 1 minute = 1 hour charge)
**Override:** Modify TarifService::calculateFee() if different logic needed

### Issue: Can't create user with same email
**Reason:** Email must be unique per user
**Solution:** Use different email address or update existing user

---

## 📊 Database Schema Quick Reference

### users
- id, name, email, password, role (admin/petugas/owner), created_at, updated_at

### zona_parkirs
- id, nama_zona, lokasi, kapasitas, created_at, updated_at

### tipe_kendaraans
- id, nama_tipe, created_at, updated_at

### tarif_parkirs
- id, tipe_kendaraan_id, harga_per_jam, diskon_member (%), created_at, updated_at

### kendaraans
- id, plat_nomor (unique), tipe_kendaraan_id, status, created_at, updated_at

### transaksi_parkirs
- id, kendaraan_id, zona_id, waktu_masuk, waktu_keluar, durasi (minutes), total_bayar, metode_pembayaran, created_at, updated_at

### members
- id, nama, plat_nomor (unique), berlaku_hingga (date), created_at, updated_at

---

## 🎨 UI Components Reference

### Buttons
- Primary (blue): Submit, Create, Add
- Secondary (gray): Cancel, Close
- Danger (red): Delete, Remove
- Info (cyan): Edit, View

### Forms
- Text inputs: Short text fields
- Select dropdowns: Choose from predefined options
- Date pickers: Calendar for date selection
- Number inputs: Monetary amounts, counts

### Tables
- Sortable columns (click header to sort)
- Pagination (if > 25 items)
- Search/filter capability (depends on component)
- Action buttons: Edit, Delete with confirmation

### Status Badges
- Green: Active, Completed, Success
- Yellow: Warning, Expired
- Red: Inactive, Error
- Blue: Info, Pending

---

## 📞 Support & Documentation

### Key Files
- `IMPLEMENTATION_STATUS.md` - Complete feature list
- `DEPLOYMENT_CHECKLIST.md` - Pre-deployment verification
- Models: `app/Models/*.php` - Database relationships
- Components: `app/Livewire/**/*.php` - Business logic
- Views: `resources/views/livewire/**/*.blade.php` - UI templates

### Model Helper Methods
- `User::isAdmin()` - Check if user is admin
- `User::isPetugas()` - Check if user is petugas
- `User::isOwner()` - Check if user is owner
- `ZonaParkir::kapasitasTersedia()` - Available spaces
- `ZonaParkir::persentasiTerisi()` - Occupancy percentage
- `Kendaraan::sedangParkir()` - Is currently parked
- `Member::isActive()` - Check membership validity

---

## ✅ System Health Check

Run this command to verify everything is working:

```bash
# Check database connection
php artisan tinker
>>> DB::connection()->getPdo()

# Check models
>>> App\Models\User::count()
>>> App\Models\ZonaParkir::count()

# Check routes
>>> route('admin.zones')
>>> route('owner.dashboard')

# Exit tinker
>>> exit
```

---

**Ready to use! 🎉**

Login with your admin credentials and start managing parking zones, rates, and members.

For more information, see IMPLEMENTATION_STATUS.md
