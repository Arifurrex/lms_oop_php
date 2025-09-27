

# 🎯 Project: Library Management System

### Scenario:
তোমাকে একটা ছোট library system বানাতে হবে যেখানে থাকবে:

  . Books

  . Members (User / Student / Teacher ইত্যাদি)

  . Library (যেখানে book issue / return হবে)


## 📝 Step 1: Book Class

 . প্রতিটা বইয়ের নাম (title)

 . লেখকের নাম (author)

 . status থাকবে → available / borrowed

### 👉 কাজ:

 . একটি Book ক্লাস বানাও।

 . কনস্ট্রাক্টরে title আর author নাও।

 . একটি borrow() মেথড → বই “borrowed” হয়ে যাক।

 . একটি returnBook() মেথড → বই আবার available হয়ে যাক।

 . একটি getInfo() মেথড → বইয়ের ডিটেইলস দেখাক।


## 📝 Step 2: Member (Abstract Class)

 . প্রতিটা member–এর নাম থাকবে।

 . Abstract class Member তৈরি করো।

 . এতে থাকবে:

  - name property

  - borrowBook(Book $book) (abstract method)

  - returnBook(Book $book) (abstract method)


## 📝 Step 3: Student & Teacher (Inheritance)

 . Student ক্লাস আর Teacher ক্লাস তৈরি করো → Member থেকে extend করবে।

 . Student একসাথে max 2 টা বই নিতে পারবে।

 . Teacher একসাথে max 5 টা বই নিতে পারবে।


## 📝 Step 4: Library Class

 . Library ক্লাস বানাও।

 . এর মধ্যে থাকবে:

  -  সব বইয়ের list (books array)

  - সব member–এর list (members array)

.মেথড:

 - addBook(Book $book)

 - addMember(Member $member)

 - showBooks() → সব বই available/borrowed স্ট্যাটাসসহ দেখাও।


## 📝 Step 5: Test Case

1. কয়েকটা book তৈরি করো।

2. কয়েকজন student ও teacher তৈরি করো।

3. Library–তে book আর member যোগ করো।

4. Student একটা বই borrow করুক, তারপর return করুক।

5. Teacher একসাথে কয়েকটা বই borrow করুক।# lms_oop_php
