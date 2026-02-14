# Database Seeders Documentation

## Overview
The database has been fully seeded with realistic test data to make all APIs functional. You can now test all features without manually creating data.

---

## Seeded Data Summary

### 1. Roles & Permissions ✅
**Created by:** `RolePermissionSeeder`

#### Roles:
- **superadmin** - Full system access (all permissions)
- **admin** - Manage categories, approve courses, moderate reviews
- **instructor** - Create/manage courses, sections, lessons
- **user** - Enroll in courses, leave reviews, track progress

#### Permissions (33 total):
- Category management (4)
- Course management (7)
- Section/Lesson management (6)
- Enrollment management (2)
- Review management (3)
- User management (4)

---

### 2. Users ✅
**Created by:** `UserSeeder`

#### Test Accounts (16 total):

**Superadmin:**
- Email: `superadmin@nbm.com`
- Password: `password123`
- Role: superadmin

**Admin:**
- Email: `admin@nbm.com`
- Password: `password123`
- Role: admin

**Instructors (4):**
1. John Smith - `john.instructor@nbm.com` / `password123`
2. Sarah Johnson - `sarah.instructor@nbm.com` / `password123`
3. Michael Brown - `michael.instructor@nbm.com` / `password123`
4. Emily Davis - `emily.instructor@nbm.com` / `password123`

**Students (10):**
1. Alice Thompson - `alice@example.com` / `password123`
2. Bob Wilson - `bob@example.com` / `password123`
3. Charlie Martinez - `charlie@example.com` / `password123`
4. Diana Garcia - `diana@example.com` / `password123`
5. Ethan Rodriguez - `ethan@example.com` / `password123`
6. Fiona Lee - `fiona@example.com` / `password123`
7. George Anderson - `george@example.com` / `password123`
8. Hannah White - `hannah@example.com` / `password123`
9. Ian Taylor - `ian@example.com` / `password123`
10. Julia Moore - `julia@example.com` / `password123`

---

### 3. Categories ✅
**Created by:** `CategorySeeder`

10 active categories created:
1. Web Development
2. Mobile Development
3. Data Science
4. Programming Languages
5. Database Design
6. Cloud Computing
7. DevOps
8. Cybersecurity
9. Game Development
10. UI/UX Design

---

### 4. Courses ✅
**Created by:** `CourseSeeder`

11 courses with different statuses:

#### Published Courses (9):
1. **Complete Web Development Bootcamp 2026** - John Smith
   - Category: Web Development
   - Price: $49.99
   - Level: Beginner
   - Duration: 300 minutes

2. **Advanced React and Redux Masterclass** - Sarah Johnson
   - Category: Web Development
   - Price: $79.99
   - Level: Advanced
   - Duration: 180 minutes

3. **React Native - Build Mobile Apps** - John Smith
   - Category: Mobile Development
   - Price: $59.99
   - Level: Intermediate
   - Duration: 240 minutes

4. **Python for Data Science and Machine Learning** - Michael Brown
   - Category: Data Science
   - Price: $89.99
   - Level: Intermediate
   - Duration: 360 minutes

5. **Java Programming Masterclass** - Sarah Johnson
   - Category: Programming Languages
   - Price: $69.99
   - Level: Beginner
   - Duration: 420 minutes

6. **Complete SQL and Database Bootcamp** - Emily Davis
   - Category: Database Design
   - Price: $44.99
   - Level: Beginner
   - Duration: 200 minutes

7. **AWS Certified Solutions Architect** - Michael Brown
   - Category: Cloud Computing
   - Price: $94.99
   - Level: Intermediate
   - Duration: 280 minutes

8. **Docker and Kubernetes Masterclass** - Emily Davis
   - Category: DevOps
   - Price: $74.99
   - Level: Intermediate
   - Duration: 260 minutes

9. **Complete UI/UX Design Bootcamp** - Emily Davis
   - Category: UI/UX Design
   - Price: $54.99
   - Level: Beginner
   - Duration: 220 minutes

#### Pending Course (1):
10. **Ethical Hacking and Cybersecurity** - John Smith
    - Status: Waiting for admin approval

#### Draft Course (1):
11. **Unity Game Development Course** - Sarah Johnson
    - Status: Being created by instructor

---

### 5. Sections ✅
**Created by:** `SectionSeeder`

Each course has 5-10 sections based on the course content:
- Introduction sections
- Core concept sections
- Advanced topic sections
- Project sections
- All properly ordered

**Total Sections Created:** ~70 sections across all courses

---

### 6. Lessons ✅
**Created by:** `LessonSeeder`

Each section has 3-5 lessons with variety:

**Lesson Types:**
- **Video lessons** - Main content delivery
- **Article lessons** - Reading materials
- **Quiz lessons** - Knowledge testing

**Features:**
- Preview lessons available (marked with `is_preview: true`)
- Realistic durations (5-35 minutes)
- Proper ordering within sections
- Video URLs included

**Total Lessons Created:** ~350 lessons across all courses

---

### 7. Enrollments ✅
**Created by:** `EnrollmentSeeder`

Realistic enrollment scenarios for 10 students:

**Enrollment Patterns:**
- Active learners with multiple courses
- New students just starting
- Completed course achievements
- Mid-progress learners
- Inactive users
- Power users with many enrollments

**Statistics:**
- Various progress levels (5% - 100%)
- Different enrollment dates (3-120 days ago)
- Completed courses marked with completion dates
- Realistic progress percentages

**Total Enrollments:** ~30 enrollments

---

### 8. Reviews ✅
**Created by:** `ReviewSeeder`

Reviews created for ~60% of enrollments (only for students with 20%+ progress):

**Rating Distribution:**
- **5 stars:** Exceptional courses, high progress students
- **4 stars:** Good courses, positive experiences
- **3 stars:** Average experiences
- **2 stars:** Below expectations
- **1 star:** Poor experiences

**Features:**
- Realistic review comments for each rating level
- Reviews posted 7-30 days after enrollment
- Higher progress correlates with better ratings
- Diverse feedback patterns

**Total Reviews:** ~18 reviews

---

### 9. Lesson Progress ✅
**Created by:** `LessonProgressSeeder`

Lesson completion tracking for all enrollments:

**Features:**
- Lessons marked complete based on course progress percentage
- Sequential lesson completion (first lessons first)
- Realistic completion dates throughout enrollment period
- Accurate progress percentage calculation

**Total Lesson Progress Records:** ~200+ records

---

## How to Use the Seeded Data

### Testing Authentication APIs

1. **Login as Student:**
```bash
POST /api/login
{
  "email": "alice@example.com",
  "password": "password123"
}
```

2. **Login as Instructor:**
```bash
POST /api/login
{
  "email": "john.instructor@nbm.com",
  "password": "password123"
}
```

3. **Login as Admin:**
```bash
POST /api/login
{
  "email": "admin@nbm.com",
  "password": "password123"
}
```

### Testing Course Browsing

```bash
# Get all published courses
GET /api/courses

# Filter by category
GET /api/courses?category_id=1

# Search courses
GET /api/courses?search=react

# Filter by level
GET /api/courses?level=beginner
```

### Testing Enrollments

```bash
# View my enrollments (as student)
GET /api/my-enrollments
Authorization: Bearer {student_token}

# Check progress
GET /api/progress/my-progress
Authorization: Bearer {student_token}
```

### Testing Instructor Features

```bash
# View my courses (as instructor)
GET /api/my-courses
Authorization: Bearer {instructor_token}

# View course statistics
GET /api/courses/1/stats
Authorization: Bearer {instructor_token}
```

### Testing Admin Features

```bash
# View pending courses
GET /api/courses/pending/all
Authorization: Bearer {admin_token}

# Approve a course
POST /api/courses/10/approve
Authorization: Bearer {admin_token}
```

---

## Data Relationships

```
Users (16)
  ├── Superadmin (1) → All permissions
  ├── Admin (1) → Approval & moderation permissions
  ├── Instructors (4) → Course creation permissions
  └── Students (10) → Enrollment & review permissions

Categories (10)
  └── Courses (11)
      ├── Published (9)
      ├── Pending (1)
      └── Draft (1)
      
Courses
  └── Sections (5-10 per course)
      └── Lessons (3-5 per section)
          └── Types: Video, Article, Quiz

Students
  └── Enrollments (1-4 per student)
      ├── Progress (5-100%)
      ├── Reviews (60% have reviews)
      └── Lesson Progress (based on % complete)
```

---

## Resetting the Database

To reset and reseed the database:

```bash
php artisan migrate:fresh --seed
php artisan passport:client --personal
```

This will:
1. Drop all tables
2. Run all migrations
3. Seed all data in correct order
4. Create fresh Passport tokens

---

## Testing Scenarios Covered

✅ **User Registration & Authentication**
- Multiple user types with different roles
- Login/logout functionality
- Token-based authentication

✅ **Course Browsing**
- Public course catalog
- Category filtering
- Search functionality
- Level filtering
- Course details with reviews

✅ **Instructor Workflow**
- Create courses (draft status)
- Add sections and lessons
- Submit for approval
- View course statistics
- Track enrollments

✅ **Admin Workflow**
- View pending courses
- Approve/reject courses
- Manage categories
- Moderate reviews

✅ **Student Workflow**
- Browse and search courses
- Enroll in courses
- Track learning progress
- Complete lessons
- Leave reviews

✅ **Progress Tracking**
- Lesson completion
- Course progress percentage
- Completion certificates (when 100%)
- Progress across multiple courses

✅ **Review System**
- Leave ratings and comments
- View course reviews
- Update own reviews
- Admin moderation

---

## Quick Test Commands

```bash
# Login as student
curl -X POST http://localhost/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"alice@example.com","password":"password123"}'

# Get enrolled courses
curl -X GET http://localhost/api/my-enrollments \
  -H "Authorization: Bearer YOUR_TOKEN"

# Browse courses
curl -X GET http://localhost/api/courses

# Get course details
curl -X GET http://localhost/api/courses/1
```

---

## Notes

- All passwords are `password123` for easy testing
- All users have verified emails
- Courses have realistic data (titles, descriptions, prices)
- Enrollments have varying progress levels
- Reviews reflect realistic user feedback
- Lesson progress aligns with enrollment progress
- All foreign key relationships are properly maintained
- Data is production-ready and follows best practices

**The API is now fully functional and ready for comprehensive testing!** 🚀
