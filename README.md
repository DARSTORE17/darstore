# Mzizima Tours & Events - Testing Setup Guide

## Quick Start

### 1. Load Seed Data

**Option A: Using phpMyAdmin (Easiest)**
1. Open http://localhost/phpmyadmin
2. Select `mzizima_tours` database
3. Click "Import" tab
4. Choose `seed-data.sql` file from the project root
5. Click "Go" to execute

**Option B: Using MySQL Command Line**
```bash
mysql -u root mzizima_tours < seed-data.sql
```

**Option C: Direct Import in Database Manager**
```
mysql> USE mzizima_tours;
mysql> SOURCE /path/to/seed-data.sql;
```

---

## Admin Credentials

After running seed data:

| Field | Value |
|-------|-------|
| **Username** | 
| **Password** | 
| **Admin Panel** | http://localhost/devid/mzizima/admin/login.php |

---

## What's Included in Seed Data

### 📸 Gallery (12 items)
- Tanzanian attractions: Mount Kilimanjaro, Serengeti, Zanzibar, etc.
- Tourist experiences: Safari, diving, cultural tours
- Event photos: Conferences, weddings, galas

**Admin Control**: Gallery Manager (`/admin/gallery.php`)
- ✅ Add/Edit/Delete gallery items
- ✅ Upload media or link external images
- ✅ Categorize by type (wildlife, culture, beach, modern_luxury_life)
- ✅ Mark as image or video

---

### 🎉 Events (8 upcoming experiences)
- Great Migration Safari Adventure
- Kilimanjaro Summit Trek
- Zanzibar Spice Island Getaway
- Ngorongoro Crater Safari
- Coastal Sunset Cruise & Dinner
- Maasai Warriors Cultural Exchange
- Lake Tanganyika Kayaking Adventure
- Tarangire National Park Photography Safari

**Admin Control**: Events Manager (`/admin/events.php`)
- ✅ Create new events with date, location, description
- ✅ Upload event cover images
- ✅ Edit event details
- ✅ Delete past events
- ✅ Search/filter events

---

### 💼 Portfolio (8 past events)
- Corporate Annual Summit 2025
- Luxury Destination Wedding
- Technology Conference 2025
- Community Cultural Festival
- Private Safari Expedition
- Hotel Grand Opening Event
- Executive Team Retreat
- Charity Gala Fundraiser

**Admin Control**: Portfolio Manager (`/admin/portfolio.php`)
- ✅ Showcase past successful events
- ✅ Add event category and date
- ✅ Upload portfolio images
- ✅ Display on public website

---

### 🎒 Packages (8 tour offerings)
- Serengeti 5-Day Safari - TZS 2,800,000
- Kilimanjaro Machame Route - TZS 2,200,000
- Zanzibar Island Escape - TZS 1,400,000
- Corporate Event Hosting - TZS 3,500,000
- Ngorongoro Crater Day Trip - TZS 850,000
- Destination Wedding Planning - Custom
- Maasai Cultural Immersion - TZS 750,000
- Photography Safari Expedition - TZS 3,200,000

**Admin Control**: Packages Manager (`/admin/packages.php`)
- ✅ Create tour/event packages with pricing
- ✅ Add package features and duration
- ✅ Upload package images
- ✅ Display on public website

---

### 👥 Team Members (4 staff)
- **Amina Hassan Mussa** - Lead Tour Consultant
- **Kelvin Dotto** - Events Producer & Coordinator
- **Neema Joseph Mwale** - Client Experience Manager
- **Hassan Kimani** - Senior Safari Guide

**Admin Control**: Team Manager (`/admin/team.php`)
- ✅ Add/edit staff profiles
- ✅ Set display order
- ✅ Upload team member photos
- ✅ Add bio and role descriptions

---

### 📋 Policies (8 terms & conditions)
- Cancellation Policy
- Safety & Health Requirements
- Environmental Commitment
- Booking Terms & Conditions
- Accessibility & Special Needs
- Photography & Media Usage
- Weather & Activity Changes
- Food & Dietary Requirements

**Admin Control**: Policies Manager (`/admin/policies.php`)
- ✅ Create/edit policy documents
- ✅ Set display order on public site
- ✅ Update terms anytime

---

### 📅 Bookings (8 test customers)
- John Smith - Serengeti Safari for 4 guests
- Sarah Johnson - Wedding Planning for 150 guests
- David Chen - Corporate Event for 200 staff
- Amara Okafor - Photography Safari for 6 guests
- Linda Martinez - Kilimanjaro Trek for 2 guests
- Ahmed Hassan - Honeymoon Package for 2 guests
- Rebecca Thompson - Cultural Tour for 25 guests
- Marco Rossi - Corporate Conference for 350 guests

**Admin Control**: Bookings Manager (`/admin/bookings.php`)
- ✅ View all incoming bookings
- ✅ Search by name, email, or service type
- ✅ View booking details (guests, date, message)
- ✅ Delete/archive old bookings
- ✅ Contact information for follow-up

---

## Admin Panel Features

### Dashboard (`/admin/dashboard.php`)
Displays real-time statistics:
- Total bookings count
- Gallery items uploaded
- Events created
- Portfolio projects
- Packages offered
- Team members
- Policies published

### Gallery Manager (`/admin/gallery.php`)
- Upload images/videos
- Link external media URLs
- Categorize by type
- Search and filter
- Edit/delete items
- View on public gallery

### Events Manager (`/admin/events.php`)
- Create upcoming events
- Set date, location, description
- Upload event cover photos
- Edit event details anytime
- Delete past events
- Events display on homepage and events page

### Portfolio Manager (`/admin/portfolio.php`)
- Showcase completed projects
- Add event category
- Upload project photos
- Edit portfolio entries
- Display past successes publicly

### Packages Manager (`/admin/packages.php`)
- Create tour/event packages
- Set pricing and duration
- List package features
- Upload package images
- Manage product offerings

### Team Manager (`/admin/team.php`)
- Add team member profiles
- Upload photos
- Write bio and role
- Control display order
- Show on public team page

### Policies Manager (`/admin/policies.php`)
- Create policy documents
- Set display order
- Update terms anytime
- Display on public policies page

### Bookings Manager (`/admin/bookings.php`)
- View all booking requests
- Search by customer or service
- See contact information
- Delete/archive bookings
- No email reply system (admin should contact manually)

---

## Testing Workflow

### 1️⃣ Initial Setup
```
a) Run seed-data.sql
b) Login to admin: username: admin, password: Admin@123
c) View dashboard to see all stats populated
```

### 2️⃣ Browse Public Website
- Visit http://localhost/devid/mzizima/
- See gallery with Tanzanian attractions
- View upcoming events
- Browse tour packages
- Check team members
- Read policies

### 3️⃣ Test Admin Functionality
- **Edit an event**: Change title/date/description
- **Add new package**: Create custom pricing option
- **Upload new image**: Add to gallery with category
- **Modify team member**: Update bio or photo
- **Update policy**: Change terms and reorder

### 4️⃣ Test Public Booking Form
- Go to homepage
- Submit booking form with test data
- Admin can view in Bookings Manager

### 5️⃣ Test Each Admin Section
Each admin page allows full CRUD:
- **C**reate new content
- **R**ead/View all items
- **U**pdate/Edit existing
- **D**elete when needed

---

## Database Structure

### Tables in mzizima_tours Database

```
admin
├── id (PK)
├── username (UNIQUE)
└── password (hashed)

bookings
├── id (PK)
├── name
├── email
├── phone
├── service_type
├── event_date
├── guests
├── message
└── created_at

gallery
├── id (PK)
├── title
├── description
├── file_name
├── category (wildlife, culture, beach, modern_luxury_life)
├── media_type (image, video)
└── created_at

events
├── id (PK)
├── title
├── location
├── event_date
├── description
├── image (filename)
└── created_at

portfolio
├── id (PK)
├── title
├── category
├── event_date
├── description
├── image (filename)
└── created_at

packages
├── id (PK)
├── title
├── type (tour, luxury, adventure)
├── price
├── duration
├── summary
├── description
├── features (JSON/text)
├── image
└── created_at

team_members
├── id (PK)
├── name
├── role
├── bio
├── image
├── sort_order
└── created_at

policies
├── id (PK)
├── title
├── summary
├── sort_order
└── created_at
```

---

## Tips for Testing

✅ **Best Practices:**
- Use admin panel to manage all content changes
- Upload real images for better testing
- Test responsive design on mobile
- Verify all admin pages have proper permissions
- Check that bookings are saved correctly
- Test search functionality in each admin section

❌ **What NOT to do:**
- Don't directly edit database for content management
- Don't delete the admin user
- Don't modify CSRF token logic
- Don't upload non-image files to gallery

---

## Troubleshooting

**Q: Seed data didn't load?**
A: Ensure database `mzizima_tours` exists. Run `database.sql` first, then `seed-data.sql`.

**Q: Admin login not working?**
A: Clear browser cache. Verify session directory exists: `/storage/sessions/`

**Q: Images not showing?**
A: Check `BASE_URL` is correct in `includes/db.php`. Should be `/devid/mzizima/`

**Q: Can't upload images?**
A: Verify `/assets/uploads/` directory exists and is writable.

**Q: Admin says "Not Authenticated"?**
A: Session might have expired. Re-login. Check PHP session settings.

---

## Next Steps

1. ✅ Load seed data with real images
2. ✅ Customize admin to add email notifications
3. ✅ Add payment processing for bookings
4. ✅ Create booking confirmation emails
5. ✅ Add analytics to dashboard
6. ✅ Implement multi-language support

<img width="736" height="552" alt="admin1" src="https://github.com/user-attachments/assets/7b1ad724-bb54-43b1-a193-ea2ce0379282" />
