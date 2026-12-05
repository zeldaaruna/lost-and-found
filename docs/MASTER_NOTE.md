# MASTER PROJECT NOTE
# CAMPUS LOST AND FOUND INFORMATION SYSTEM

## 1. PROJECT OVERVIEW

**Project Name:** Campus Lost and Found Information System

**Project Type:** Web-Based Information System

**Project Folder:** `upnvj-lost-found`

**Main Documentation:** `docs/MASTER_NOTE.md`

**GitHub Repository:** https://github.com/zeldaaruna/lost-and-found

**Academic Context:** Academic group project for the Information Systems Study Program, Faculty of Computer Science, Universitas Pembangunan Nasional "Veteran" Jakarta (UPNVJ).

This project focuses on developing a web-based Campus Lost and Found Information System to help students report, find, and claim lost or found items within the campus environment.

The system provides a centralized platform for managing lost and found item information. It is designed to replace scattered reporting methods with a more organized, accessible, and efficient process.

The application must be developed into a fully functional web-based information system, not merely a static UI prototype.

The website must be dynamic and responsive, allowing users to access and operate the system comfortably through smartphones, tablets, laptops, and desktop PCs.

---

## 2. PROJECT OBJECTIVES

The main objectives are:

1. Provide a centralized platform for lost and found item information.
2. Allow students to submit lost-item and found-item reports.
3. Allow students to browse and view item listings and details.
4. Allow students to submit ownership claims for found items.
5. Allow students to monitor their submitted reports and claims.
6. Allow administrators to manage submitted reports.
7. Allow administrators to verify ownership claims.
8. Allow administrators to update item statuses.
9. Provide an accessible and responsive user interface across different devices.

---

## 3. TECHNOLOGY STACK

Current development environment:

- Backend Framework: Laravel
- Programming Language: PHP
- Frontend: Blade, HTML, CSS, and JavaScript
- Database: MySQL / MariaDB
- Local Development Environment: Laravel Herd on macOS
- Code Editor: Antigravity
- Version Control: Git and GitHub
- Dependency Management: Composer and npm

Development instructions:

- Inspect the existing project configuration before introducing new technologies or dependencies.
- Review `composer.json`, `package.json`, and existing Laravel files before making changes.
- Use the existing project structure as the starting point.
- Do not replace the framework or rebuild the project unnecessarily.
- Use the database configuration already established in the project unless changes are necessary.

---

## 4. SYSTEM ACTORS

The system has two main actors.

### A. Mahasiswa (Student)

Students can:

1. Log in to the system.
2. Access the student dashboard.
3. View lost item listings.
4. View found item listings.
5. View item details.
6. Report lost items.
7. Report found items.
8. Submit ownership claims for found items.
9. View their submitted reports.
10. Monitor their report statuses.
11. View their submitted claims.
12. Monitor their claim statuses.

### B. Admin (Administrator)

Administrators can:

1. Log in to the administrator interface.
2. Access the administrator dashboard.
3. View submitted item reports.
4. Filter and search reports.
5. View report details.
6. View submitted ownership claims.
7. Review claim information and ownership evidence.
8. Approve or reject ownership claims.
9. Provide rejection reasons when necessary.
10. Update item statuses.
11. View item details.

---

## 5. SYSTEM BUSINESS RULES

These business rules must be followed throughout development.

1. Students can submit lost-item and found-item reports directly through the system.
2. Submitted reports are recorded directly after successful data validation.
3. Student reports do not require administrator approval before being recorded.
4. Administrators can view and manage submitted reports, but must not be given a report approval workflow.
5. Students can submit ownership claims for found items.
6. Administrators are responsible for verifying ownership claims.
7. Administrators can approve or reject ownership claims based on the submitted information and ownership evidence.
8. The system must save claim verification results.
9. Students can monitor the status of their own reports and claims.
10. Administrators can update item statuses when necessary.
11. Students must not access administrative functions.
12. Students must only be able to access their own private reports and claims.
13. Administrators must have access to administrative management functions.
14. Automatic item matching or automatic item recommendation is not included in the current project scope.

Do not introduce features that contradict these business rules.

---

## 6. SYSTEM MODULES AND FUNCTIONAL REQUIREMENTS

### A. Authentication

The system provides authentication for students and administrators.

Required functionality:

- Login.
- Logout.
- Role identification.
- Role-based redirection.
- Route protection based on user roles.

After successful authentication, users are redirected to their respective dashboards.

### B. Student Dashboard

The student dashboard serves as the main page after a student successfully logs in.

It provides navigation to:

- Lost Items.
- Found Items.
- Report Lost Item.
- Report Found Item.
- My Reports.
- My Claims.

### C. Lost Items

This module displays reports of lost items.

Features:

- Display a list of lost items.
- Display relevant item information.
- Provide item detail pages.
- Support search and filtering when available in the existing design.

### D. Found Items

This module displays reports of found items.

Features:

- Display a list of found items.
- Display relevant item information.
- Provide item detail pages.
- Allow students to submit ownership claims.

### E. Report Lost Item

Students can submit information about an item they have lost.

The form should support relevant information such as:

- Item name.
- Item category.
- Item description.
- Date lost.
- Location lost.
- Contact information.
- Additional notes.
- Item photo, if supported by the existing design.

The submitted report must be recorded directly after successful validation.

### F. Report Found Item

Students can submit information about an item they have found.

The form should support relevant information such as:

- Item name.
- Item category.
- Item description.
- Date found.
- Location found.
- Contact information.
- Additional notes.
- Item photo, if supported by the existing design.

The submitted report must be recorded directly after successful validation.

### G. My Reports

Students can view their own submitted reports.

The page should display:

- Report information.
- Report type.
- Submission date.
- Current report or item status.
- Relevant report details.

Students must only be able to access their own reports.

### H. My Claims

Students can view their submitted ownership claims.

The page should display:

- Claimed item information.
- Claim submission date.
- Claim status.
- Verification information when available.

Students must only be able to access their own claims.

### I. Administrator Dashboard

The administrator dashboard provides an overview of system activity.

Follow the existing UI design for dashboard content and navigation.

### J. Manage Reports

Administrators can:

- View submitted reports.
- Filter reports by type.
- Search reports.
- View report details.

Important: This module is for report management and review. It does not include report approval or verification because reports are recorded directly when submitted by students.

### K. Manage Claims

Administrators can:

- View submitted claims.
- View claim details.
- Review claim information.
- Review ownership evidence.
- Approve or reject claims.

### L. Claim Verification

Administrators review ownership claims and supporting evidence.

The system must support:

- Reviewing submitted claim information.
- Reviewing ownership evidence.
- Approving valid claims.
- Rejecting invalid claims.
- Recording rejection reasons.
- Saving verification results.
- Updating claim statuses.

### M. Item Details and Status Management

Administrators can:

- View complete item information.
- Select a new item status.
- Submit status changes.
- Review the updated item status.

The system must validate and save status changes.

---

## 7. DATABASE DESIGN

The conceptual database consists of four main entities.

### A. USER

Stores user information and account roles.

Suggested attributes:

- user_id
- name
- email
- password
- role
- created_at
- updated_at

### B. BARANG (ITEM)

Stores information about reported lost and found items.

Suggested attributes:

- barang_id
- item_name
- category
- description
- item_type
- item_date
- location
- photo
- item_status
- created_at
- updated_at

### C. LAPORAN (REPORT)

Stores student-submitted lost and found reports.

Suggested attributes:

- laporan_id
- user_id
- barang_id
- report_type
- report_date
- contact_information
- additional_notes
- report_status
- created_at
- updated_at

### D. KLAIM (CLAIM)

Stores ownership claims submitted by students.

Suggested attributes:

- klaim_id
- user_id
- laporan_id
- claim_date
- ownership_proof
- additional_notes
- claim_status
- verified_by
- verification_date
- verification_notes
- created_at
- updated_at

### Database Implementation Guidelines

- The four entities represent the conceptual database design.
- Review the actual Laravel database structure before implementing migrations.
- Determine appropriate primary keys, foreign keys, relationships, and data types.
- Avoid creating duplicate tables or columns.
- Maintain referential integrity.
- Use Laravel Eloquent relationships where appropriate.
- Apply appropriate validation rules.
- Ensure that the database structure supports the actual business processes.
- Do not assume that suggested attributes must be implemented exactly as written. Review their relevance to the existing design and system requirements first.

---

## 8. UML USE CASE DIAGRAM

The project has an existing Use Case Diagram describing interactions between two actors and the system.

### A. Student Use Cases

- Login.
- View Item Listings.
- Report Lost Item.
- Report Found Item.
- View Item Details.
- Submit Item Claim.
- View Report/Claim Status.

### B. Administrator Use Cases

- Login.
- View Item Listings.
- View Item Reports.
- Verify Claims.
- Update Item Status.

### UML Consistency Note

The existing Use Case Diagram includes an administrator use case named "Memverifikasi Laporan".

However, the latest approved business rule states that student reports are recorded directly without administrator approval.

Therefore, the Use Case Diagram must be reviewed and updated to remove or revise the "Memverifikasi Laporan" use case.

Administrators can view and manage reports, but they do not approve or verify submitted reports.

The latest approved business rules must take priority over outdated diagram elements.

---

## 9. UML ACTIVITY DIAGRAM DOCUMENTATION

The project has developed 10 Activity Diagrams describing the workflows of students and administrators.

All Activity Diagram workflows are documented directly in this Master Note. Separate Activity Diagram documentation files are not required.

These workflows must be used as references during application development.

### A. STUDENT ACTIVITY DIAGRAMS

#### 1. Login

Workflow:

1. The user opens the login page.
2. The system displays the login page.
3. The user enters an email and password.
4. The user clicks Login.
5. The system validates the login credentials.
6. If the credentials are invalid, the system displays a login failure message and asks the user to enter the credentials again.
7. If the credentials are valid, the system checks the user's role.
8. The system redirects the user to the Student Dashboard or Administrator Dashboard according to the assigned role.
9. The process ends.

#### 2. Report Lost Item

Workflow:

1. The student opens the Report Lost Item menu.
2. The system displays the lost-item reporting form.
3. The student enters item information.
4. The student uploads an item photo.
5. The system saves the uploaded photo.
6. The student clicks Submit Report.
7. The system validates the report information.
8. If the data is incomplete, the system displays an error message and asks the student to complete the form.
9. If the data is complete, the system saves the report.
10. The system displays a successful submission confirmation and report status.
11. The process ends.

#### 3. Report Found Item

Workflow:

1. The student opens the Report Found Item menu.
2. The system displays the found-item reporting form.
3. The student enters item information.
4. The student uploads an item photo.
5. The system saves the uploaded photo.
6. The student clicks Submit Report.
7. The system validates the report information.
8. If the data is incomplete, the system displays an error message and asks the student to complete the form.
9. If the data is complete, the system saves the report.
10. The system displays a successful submission confirmation and report status.
11. The process ends.

#### 4. View Item Listings

Workflow:

1. The student opens the Item List menu.
2. The system displays the available item listings.
3. The student selects the item type, either Lost or Found.
4. The system displays listings based on the selected type.
5. The student uses filters or search functionality.
6. The system processes the search or filtering request.
7. The system checks whether matching data exists.
8. If no item is found, the system displays a Data Not Found message.
9. If matching items exist, the system displays the search or filtering results.
10. The student selects an item.
11. The system displays the item details.
12. The student views the item details.
13. The process ends.

#### 5. Submit Item Claim

Workflow:

1. The student opens the item list.
2. The student selects an item.
3. The system displays the item details.
4. The student clicks Submit Claim.
5. The system displays the claim form.
6. The student enters claim information.
7. The student uploads ownership evidence.
8. The system saves the uploaded evidence.
9. The student clicks Submit Claim.
10. The system validates the claim information.
11. If the data is incomplete, the system displays an error message and asks the student to complete the form.
12. If the data is complete, the system saves the claim submission.
13. The system sets the claim status to Pending Verification.
14. The system displays a submission confirmation.
15. The process ends.

#### 6. View Report and Claim Status

Workflow:

1. The student opens the Status menu.
2. The system displays the status menu.
3. The student selects Reports or Claims.
4. The system processes the selected option.
5. If Reports is selected, the system retrieves report data and displays report statuses.
6. If Claims is selected, the system retrieves claim data and displays claim statuses.
7. The student views the related item details.
8. The process ends.

### B. ADMINISTRATOR ACTIVITY DIAGRAMS

#### 7. Administrator Login

Workflow:

1. The administrator opens the login page.
2. The system displays the login page.
3. The administrator enters an email and password.
4. The administrator clicks Login.
5. The system validates the login credentials.
6. If the credentials are invalid, the system displays a login failure message and requests the credentials again.
7. If the credentials are valid, the system checks the user's role.
8. The system redirects the administrator to the Administrator Dashboard.
9. The process ends.

#### 8. View Item Reports

Workflow:

1. The administrator opens the Item Reports menu.
2. The system displays the submitted report list.
3. The administrator selects the report type, either Lost or Found.
4. The system displays reports based on the selected type.
5. The administrator uses filters or search functionality.
6. The system processes the search or filtering request.
7. The system checks whether matching reports exist.
8. If no data is found, the system displays a Data Not Found message.
9. If reports exist, the system displays the search or filtering results.
10. The administrator selects a report.
11. The system displays the report details.
12. The administrator views the report details.
13. The process ends.

Important: This workflow only describes viewing and managing reports. It does not include administrator approval or report verification.

#### 9. Verify Item Claims

Workflow:

1. The administrator opens the Claims menu.
2. The system displays the claim list.
3. The administrator selects a claim.
4. The system displays the claim details.
5. The administrator reviews the claim information and ownership evidence.
6. The administrator determines whether the claim is valid.
7. If the claim is invalid, the administrator provides a rejection reason.
8. If the claim is valid, the administrator approves the claim.
9. The system updates the claim status to Rejected or Accepted according to the decision.
10. The system saves the verification result.
11. The administrator views the verification result.
12. The process ends.

#### 10. Update Item Status

Workflow:

1. The administrator opens the Item Status menu.
2. The system displays the item list.
3. The administrator selects an item.
4. The system displays the item details.
5. The administrator selects a new status.
6. The administrator clicks Save.
7. The system validates the status change.
8. If the change is invalid, the system displays an error message and asks the administrator to select another status.
9. If the change is valid, the system saves the new status.
10. The system displays a confirmation message.
11. The system displays the updated item status.
12. The process ends.

### C. ACTIVITY DIAGRAM IMPLEMENTATION RULES

1. Use the existing Activity Diagrams as workflow references.
2. Maintain consistency between activity flows, use cases, database relationships, business rules, and application functionality.
3. Student-submitted reports are saved directly after successful validation.
4. Administrator approval is not required for submitted reports.
5. Administrator verification applies to ownership claims.
6. Claim verification results must be stored and reflected in the student's claim status.
7. Item status changes must be validated and saved by the system.
8. Do not introduce automatic item matching or other workflows outside the agreed project scope.
9. If an existing diagram conflicts with the latest approved business rules, identify the conflict before changing the implementation.

---

## 10. USER INTERFACE STRUCTURE

The system has two separate interfaces.

### A. Student Interface

1. Student Login.
2. Student Dashboard.
3. Lost Items Listing.
4. Lost Item Details.
5. Found Items Listing.
6. Found Item Details.
7. Report Lost Item Form.
8. Report Found Item Form.
9. My Reports.
10. My Claims.

### B. Administrator Interface

1. Administrator Login.
2. Administrator Dashboard.
3. Manage Reports.
4. Manage Claims.
5. Claim Verification.
6. Item Details.
7. Item Status Management.

### UI/UX Guidelines

- Follow the existing Figma/UI design as the primary visual reference.
- Maintain visual consistency throughout the application.
- Preserve the established color palette, typography, spacing, layout, navigation, buttons, cards, tables, and status indicators.
- Do not arbitrarily redesign existing interfaces.
- Improve usability where necessary without changing the agreed design direction.
- Ensure that forms, buttons, navigation, and interactive elements work correctly.
- Provide clear validation messages and feedback for user actions.

---

## 11. RESPONSIVE AND DYNAMIC WEB DESIGN

The application must be responsive and accessible across different screen sizes and devices.

The website must work properly on:

1. Smartphones.
2. Tablets.
3. Laptops.
4. Desktop PCs.

### A. Responsive Design Requirements

The layout must automatically adjust according to the user's screen size.

Implement responsive behavior for:

- Navigation bars and menus.
- Student and administrator dashboards.
- Item listing cards.
- Item detail pages.
- Reporting forms.
- Claim forms.
- Tables and data lists.
- Buttons and interactive components.
- Images and uploaded photos.
- Page layouts and content containers.

### B. Mobile Interface

On smartphones:

- Ensure that the website fits smaller screens.
- Avoid unintended horizontal scrolling.
- Use mobile-friendly navigation.
- Stack content vertically when appropriate.
- Make buttons and form controls comfortable to tap.
- Ensure that text remains readable.
- Adjust cards, images, tables, and forms to fit the available width.
- Ensure that administrative pages remain usable on mobile devices.

### C. Tablet Interface

On tablets:

- Adjust layouts to make effective use of medium-sized screens.
- Maintain readable spacing and content hierarchy.
- Ensure that navigation and interactive components remain accessible.

### D. Laptop and Desktop Interface

On laptops and desktop PCs:

- Use the available screen space effectively.
- Maintain a clean and organized layout.
- Preserve the visual hierarchy of dashboards, tables, forms, and item cards.
- Avoid unnecessarily stretched content.

### E. Dynamic Functionality

The application must not be a static website.

Data and interface content must respond to actual user interactions and database changes.

Examples:

- Item listings must be retrieved from the database.
- Search and filtering must operate on actual item data.
- New reports must appear in the relevant listings after submission.
- Students must see their own reports and claims.
- Administrators must see submitted reports and claims.
- Claim status changes must be reflected in the student's interface.
- Updated item statuses must be displayed consistently.
- Uploaded images must be stored and displayed correctly.

### F. Responsive Implementation Guidelines

- Use responsive CSS and appropriate media queries.
- Use the existing frontend framework or styling setup if one is already configured.
- Use flexible layouts such as Flexbox and CSS Grid where appropriate.
- Avoid fixed widths that break on smaller screens.
- Use responsive images.
- Test layouts at different screen sizes.
- Do not create separate unrelated websites for mobile and desktop.
- Maintain one consistent application with adaptive layouts.

Responsive design is a core system requirement, not an optional enhancement.

---

## 12. DEVELOPMENT GUIDELINES

Antigravity acts as the development assistant for this project.

Follow these instructions:

1. Always inspect the existing project structure before modifying files.
2. Understand the existing code before creating new components or features.
3. Follow Laravel conventions and best practices.
4. Write clean, readable, and maintainable code.
5. Separate responsibilities between routes, controllers, models, and views.
6. Use Laravel migrations for database schema changes.
7. Use Eloquent ORM for database operations where appropriate.
8. Implement server-side validation for important forms.
9. Implement authentication and role-based authorization.
10. Prevent students from accessing other students' private data.
11. Protect administrative routes and functions.
12. Handle errors and validation feedback properly.
13. Keep frontend components consistent with the existing UI design.
14. Implement responsive layouts for all relevant pages.
15. Avoid unnecessary dependencies.
16. Do not delete or overwrite existing code without understanding its purpose.
17. Do not create duplicate implementations of existing features.
18. Do not use dummy or hardcoded data as a substitute for actual database functionality in completed modules.
19. Ensure that implemented features work with the database.
20. Ensure that all interfaces work on mobile, tablet, laptop, and desktop screens.
21. Follow the established business rules and UML workflows.
22. Do not introduce additional features outside the agreed scope without asking first.

---

## 13. SECURITY AND DATA MANAGEMENT

The application must implement appropriate security practices.

Requirements:

- Use Laravel authentication and authorization mechanisms.
- Protect passwords using secure password hashing.
- Validate user input on the server side.
- Protect against unauthorized access to private student data.
- Restrict administrative functions to administrator accounts.
- Validate uploaded files, including file type and size.
- Store uploaded files using appropriate Laravel storage mechanisms.
- Avoid exposing sensitive configuration or credentials.
- Keep `.env` files out of the GitHub repository.
- Use `.env.example` only for non-sensitive configuration examples.
- Apply appropriate database constraints and relationships.
- Handle errors without exposing sensitive application details.

---

## 14. DEVELOPMENT WORKFLOW

Develop the application incrementally.

### Phase 1: Project Inspection

- Inspect the Laravel project structure.
- Review existing frontend assets and configuration.
- Identify current implementation progress.
- Review available UI references.
- Review the existing UML workflows described in this document.
- Identify missing components and inconsistencies.

### Phase 2: Database Implementation

- Finalize database relationships.
- Create or update migrations.
- Create models and relationships.
- Configure database connectivity.
- Verify database operations.

### Phase 3: Authentication and Authorization

- Implement student and administrator authentication.
- Implement role-based access control.
- Implement role-based redirection.
- Protect routes and application functions.

### Phase 4: Student Features

- Student dashboard.
- Lost item listings and details.
- Found item listings and details.
- Lost item reporting.
- Found item reporting.
- My Reports.
- My Claims.
- Claim submission.
- Status monitoring.

### Phase 5: Administrator Features

- Administrator dashboard.
- Manage Reports.
- Manage Claims.
- Claim Verification.
- Item Details.
- Item Status Management.

### Phase 6: Responsive Implementation

- Implement responsive layouts.
- Adjust navigation for mobile devices.
- Adapt dashboards, cards, forms, and tables.
- Verify mobile, tablet, laptop, and desktop layouts.

### Phase 7: Integration and Testing

- Test all forms and validations.
- Test database operations.
- Test authentication and authorization.
- Test student workflows.
- Test administrator workflows.
- Test report and claim status updates.
- Test responsive behavior.
- Fix errors and verify that all modules work together.

---

## 15. TESTING REQUIREMENTS

Testing must cover functional and responsive aspects.

### A. Functional Testing

Verify that:

- Students can log in.
- Administrators can log in.
- Users are redirected according to their roles.
- Students can submit lost-item reports.
- Students can submit found-item reports.
- Reports are stored directly after successful validation.
- Students can browse and search item listings.
- Students can view item details.
- Students can submit ownership claims.
- Administrators can view submitted reports.
- Administrators can verify claims.
- Claim statuses are updated correctly.
- Administrators can update item statuses.
- Students can view their own reports and claims.
- Unauthorized access is prevented.

### B. Responsive Testing

Verify that:

- The application displays correctly on smartphones.
- The application displays correctly on tablets.
- The application displays correctly on laptops.
- The application displays correctly on desktop PCs.
- Navigation remains usable on smaller screens.
- Forms remain readable and functional.
- Tables and cards do not break the layout.
- Images scale correctly.
- Buttons and interactive elements remain accessible.
- No unintended horizontal overflow occurs.

### C. Integration Testing

Verify that:

- Frontend forms communicate correctly with the backend.
- Database records are created and updated correctly.
- Uploaded images are stored and retrieved correctly.
- Status updates are reflected across relevant pages.
- Student and administrator interfaces display consistent data.

---

## 16. CURRENT PROJECT STATUS

The project currently has an initialized Laravel application.

Current setup:

- Project folder: `upnvj-lost-found`.
- Laravel project initialized.
- Git repository initialized.
- Initial commit created.
- Main branch: `main`.
- GitHub remote configured:
  `https://github.com/zeldaaruna/lost-and-found`

The project has also developed:

- System requirements.
- Student and administrator use cases.
- Use Case Diagram.
- 10 Activity Diagrams.
- UI/UX design references.

The existence of a Laravel project does not mean that all application features have already been implemented.

The current codebase must be inspected to determine actual implementation progress.

Do not assume that any planned feature is already functional without checking the existing code.

---

## 17. DOCUMENTATION AND REFERENCE FILES

The main project documentation is stored in:

`docs/MASTER_NOTE.md`

This document contains the complete project requirements, including:

- Project overview and objectives.
- System actors and business rules.
- Functional requirements.
- Conceptual database design.
- Use Case Diagram description.
- All 10 Activity Diagram workflows.
- User interface requirements.
- Responsive and dynamic web design requirements.
- Development guidelines.
- Security requirements.
- Development workflow.
- Testing requirements.

Use `docs/MASTER_NOTE.md` as the primary reference throughout development.

All Use Case and Activity Diagram descriptions are documented directly in this Master Note.

Separate Activity Diagram documentation files are not required for development reference.

Do not create duplicate documentation unless explicitly requested.

---

## 18. IMPORTANT INSTRUCTIONS FOR ANTIGRAVITY

Before starting any implementation:

1. Read and understand `docs/MASTER_NOTE.md`.
2. Inspect the existing Laravel project structure.
3. Identify which features are already implemented and which are still missing.
4. Review existing UI/UX references and available project materials.
5. Compare the existing implementation with the requirements in this document.
6. Do not assume that planned features have already been implemented.
7. Do not immediately generate the entire application in one operation.
8. Work incrementally and explain which files will be created or modified.
9. When a requirement is unclear, ask before making major architectural decisions.
10. Do not introduce unnecessary dependencies or technologies.
11. Preserve existing working code unless a modification is required.
12. Follow the responsive design requirements throughout development.
13. After completing each development task, summarize:
    - What was implemented.
    - Which files were created or modified.
    - Database changes, if any.
    - How to test the implementation.
    - Responsive behavior that was implemented.
    - Any remaining issues.

Always prioritize the latest approved requirements and business rules over outdated diagram elements or assumptions.

---

## 19. FINAL DEVELOPMENT PRINCIPLES

Build a fully functional, database-connected, responsive Campus Lost and Found Information System that follows the defined requirements, business processes, user roles, UML workflows, and existing UI/UX design.

The application must:

- Work as a functional web application.
- Support student and administrator roles.
- Use actual database operations.
- Follow the agreed business rules.
- Maintain consistency between the UI, backend, and database.
- Be responsive across smartphones, tablets, laptops, and desktop PCs.
- Provide a consistent and user-friendly experience.
- Follow appropriate security and maintainability practices.

Prioritize correctness, consistency, responsiveness, security, and functional completeness over unnecessary complexity.

Do not introduce features outside the agreed project scope without asking for approval first.