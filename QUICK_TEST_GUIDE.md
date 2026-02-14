# Quick API Testing Guide

## Test the Seeded Data

### 1. Test Login (Get Token)

**Student Login:**
```bash
curl -X POST http://localhost/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"alice@example.com\",\"password\":\"password123\"}"
```

**Instructor Login:**
```bash
curl -X POST http://localhost/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"john.instructor@nbm.com\",\"password\":\"password123\"}"
```

**Admin Login:**
```bash
curl -X POST http://localhost/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@nbm.com\",\"password\":\"password123\"}"
```

---

### 2. Browse Courses (Public - No Auth Required)

```bash
# Get all courses
curl http://localhost/api/courses

# Get categories
curl http://localhost/api/categories

# Get single course with details
curl http://localhost/api/courses/1

# Search courses
curl "http://localhost/api/courses?search=react"

# Filter by category
curl "http://localhost/api/courses?category_id=1"

# Filter by level
curl "http://localhost/api/courses?level=beginner"
```

---

### 3. Student Features (Requires Student Token)

Replace `YOUR_TOKEN` with the token from login response.

```bash
# Get my enrollments
curl http://localhost/api/my-enrollments \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get my progress
curl http://localhost/api/progress/my-progress \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get course progress
curl http://localhost/api/progress/course/1 \
  -H "Authorization: Bearer YOUR_TOKEN"

# Enroll in a new course
curl -X POST http://localhost/api/enroll \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"course_id\":8}"

# Mark lesson as complete
curl -X POST http://localhost/api/progress/complete-lesson \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"lesson_id\":1}"

# Create a review
curl -X POST http://localhost/api/reviews \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"course_id\":1,\"rating\":5,\"comment\":\"Amazing course!\"}"
```

---

### 4. Instructor Features (Requires Instructor Token)

```bash
# Get my courses
curl http://localhost/api/my-courses \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get course statistics
curl http://localhost/api/courses/1/stats \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create a new course
curl -X POST http://localhost/api/courses \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"category_id\":1,\"title\":\"Test Course\",\"description\":\"Test Description\",\"price\":49.99,\"level\":\"beginner\"}"

# Submit course for approval
curl -X POST http://localhost/api/courses/10/submit \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create section
curl -X POST http://localhost/api/sections \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"course_id\":1,\"title\":\"New Section\",\"order\":1}"

# Create lesson
curl -X POST http://localhost/api/lessons \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"section_id\":1,\"title\":\"New Lesson\",\"type\":\"video\",\"duration\":15,\"order\":1}"
```

---

### 5. Admin Features (Requires Admin Token)

```bash
# Get pending courses
curl http://localhost/api/courses/pending/all \
  -H "Authorization: Bearer YOUR_TOKEN"

# Approve a course
curl -X POST http://localhost/api/courses/10/approve \
  -H "Authorization: Bearer YOUR_TOKEN"

# Reject a course
curl -X POST http://localhost/api/courses/10/reject \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create category
curl -X POST http://localhost/api/categories \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"name\":\"New Category\",\"description\":\"Test Description\"}"

# Delete review
curl -X DELETE http://localhost/api/admin/reviews/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Using Postman/Thunder Client

### Import This Collection:

1. **Variables:**
   - `base_url`: `http://localhost/api`
   - `student_token`: (Get from login)
   - `instructor_token`: (Get from login)
   - `admin_token`: (Get from login)

2. **Headers (for all requests):**
   - `Accept`: `application/json`
   - `Content-Type`: `application/json`
   - `Authorization`: `Bearer {{token}}`

3. **Common Requests:**

**Login:**
```
POST {{base_url}}/login
Body:
{
  "email": "alice@example.com",
  "password": "password123"
}
```

**Get Courses:**
```
GET {{base_url}}/courses
```

**Get My Enrollments:**
```
GET {{base_url}}/my-enrollments
Headers: Authorization: Bearer {{student_token}}
```

---

## Expected Results

### After Seeding:
- ✅ 10 Categories
- ✅ 11 Courses (9 published, 1 pending, 1 draft)
- ✅ ~70 Sections
- ✅ ~350 Lessons
- ✅ 16 Users (1 superadmin, 1 admin, 4 instructors, 10 students)
- ✅ ~30 Enrollments
- ✅ ~18 Reviews
- ✅ ~200+ Lesson Progress records

### Sample API Responses:

**GET /api/courses (Success):**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Complete Web Development Bootcamp 2026",
      "price": "49.99",
      "level": "beginner",
      "status": "published",
      "instructor": {
        "id": 3,
        "name": "John Smith"
      },
      "category": {
        "id": 1,
        "name": "Web Development"
      }
    }
  ]
}
```

**POST /api/login (Success):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

**GET /api/my-enrollments (Success):**
```json
[
  {
    "id": 1,
    "progress": 65,
    "enrolled_at": "2025-12-08T10:00:00Z",
    "course": {
      "id": 1,
      "title": "Complete Web Development Bootcamp 2026"
    }
  }
]
```

---

## Troubleshooting

### Issue: 401 Unauthorized
- Make sure you're including the `Authorization: Bearer TOKEN` header
- Verify the token is valid (login again)
- Check that `Accept: application/json` header is present

### Issue: 403 Forbidden
- User doesn't have required role/permission
- For instructor endpoints, make sure you're logged in as instructor
- For admin endpoints, make sure you're logged in as admin

### Issue: 404 Not Found
- Check the URL is correct
- Verify the resource ID exists in database
- Make sure you're using `/api/` prefix

### Issue: 422 Validation Error
- Check required fields are provided
- Verify data types (numbers, strings, etc.)
- Review field validation rules in documentation

---

## Quick Verification

Run these commands to verify seeding worked:

```bash
# Should return 11 courses
curl http://localhost/api/courses

# Should return 10 categories
curl http://localhost/api/categories

# Should return a token
curl -X POST http://localhost/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"alice@example.com","password":"password123"}'

# Should return enrollments (use token from above)
curl http://localhost/api/my-enrollments \
  -H "Authorization: Bearer YOUR_TOKEN"
```

All APIs are now **fully functional** with realistic test data! 🎉
