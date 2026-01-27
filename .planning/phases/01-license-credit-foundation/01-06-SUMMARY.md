---
phase: 01-license-credit-foundation
plan: 06
subsystem: user-management
tags: [tier-assignment, in-person-training, hungarian, admin, student]
requires: [01-01, 01-04]
provides:
  - Tier assignment with full history (FEL-08, FEL-09)
  - Tier-course relationship foundation (FEL-10)
  - In-person training registration for students (FEL-12)
  - Admin training completion tracking with credit award (FEL-13)
affects: [Phase 2]
tech-stack:
  added: []
  patterns:
    - History tracking with valid_until pattern
    - Hungarian UI throughout
    - Service layer integration for credit awards
key-files:
  created:
    - database/migrations/2026_01_27_000007_create_tier_assignments_table.php
    - database/migrations/2026_01_27_000008_create_in_person_trainings_table.php
    - app/Models/Tier.php
    - app/Models/TierAssignment.php
    - app/Models/InPersonTraining.php
    - app/Models/InPersonTrainingRegistration.php
    - app/Http/Controllers/Admin/TierAssignmentController.php
    - app/Http/Controllers/Admin/InPersonTrainingController.php
    - app/Http/Controllers/student/InPersonTrainingController.php
    - resources/views/admin/tier_assignments/index.blade.php
    - resources/views/admin/tier_assignments/history.blade.php
    - resources/views/admin/tier_assignments/tiers.blade.php
    - resources/views/admin/in_person_trainings/index.blade.php
    - resources/views/admin/in_person_trainings/create.blade.php
    - resources/views/admin/in_person_trainings/registrations.blade.php
    - resources/views/frontend/default/student/in_person_trainings/index.blade.php
    - resources/views/frontend/default/student/in_person_trainings/my_registrations.blade.php
  modified:
    - app/Models/User.php
    - routes/admin.php
    - routes/student.php
decisions:
  - context: "Tier assignment history tracking (FEL-09)"
    decision: "Use valid_until pattern with null for current assignment"
    rationale: "Simple query pattern, preserves full history, clear active assignment identification"
    impact: "Efficient history queries, easy to find current tier with whereNull('valid_until')"
  - context: "In-person training capacity tracking"
    decision: "Calculate available spots dynamically via accessor"
    rationale: "Always accurate, no synchronization issues, simple implementation"
    impact: "Real-time capacity information, no stale data"
  - context: "Credit award on training completion (FEL-13)"
    decision: "Award to all active licenses automatically"
    rationale: "User may have multiple active licenses, all should benefit from training"
    impact: "Comprehensive credit tracking, matches system design"
  - context: "Training registration statuses"
    decision: "Five-state model: registered, attended, completed, no_show, cancelled"
    rationale: "Granular tracking enables accurate reporting and credit award control"
    impact: "Admin can mark attendance separately from completion, prevents premature credit awards"
metrics:
  duration: 8 minutes
  completed: 2026-01-27
---

# Phase 01 Plan 06: Tier Assignment & In-Person Training Summary

**One-liner:** Admin manages tier assignments with full history and in-person trainings; students register for trainings; automatic credit awards on completion.

## What Was Built

### 1. Tier Assignment System (Task 1 & 3)

**Database Schema (FEL-08, FEL-09, FEL-10):**
- **tiers table**: Reference table for tier types (NB I, NB II, NB I/B, etc.)
  - name, slug, description, sort_order, is_active
- **tier_assignments table**: Assignment history with valid_until pattern
  - user_id, tier_id, assigned_at, valid_until (null = current)
  - assigned_by (admin who made assignment), notes
  - Index on [user_id, valid_until] for fast current tier lookup
- **tier_courses table**: Junction for tier-content relationships (FEL-10 foundation)
  - tier_id, course_id, is_required (kötelező tananyag flag)

**Models:**
- `Tier`: Basic tier management with relationships
  - hasMany(TierAssignment), belongsToMany(Course, 'tier_courses')
  - scopeActive() for filtering active tiers
- `TierAssignment`: History tracking with scopes
  - scopeCurrent() filters to valid_until IS NULL
  - Relationships to User, Tier, and assignedBy (User)
- User model extended with:
  - tierAssignments(), currentTier(), tierHistory() relationships

**Admin Interface:**
- Tier assignment page showing all students/instructors with current tier
- Dropdown to select new tier, assign button per row
- Auto-closes previous assignment (sets valid_until) when new tier assigned
- History view shows full timeline of user's tier changes
- Tier management page for creating new tier types
- All text in Hungarian

### 2. In-Person Training System (Task 2 & 4)

**Database Schema (FEL-12, FEL-13):**
- **in_person_trainings table**: Training events
  - title, description, location
  - starts_at, ends_at (datetime)
  - max_participants (nullable = unlimited), credit_points
  - target_user_group_id (filter by group)
  - status: scheduled, ongoing, completed, cancelled
  - created_by (admin)
- **in_person_training_registrations table**: User registrations
  - training_id, user_id (unique together)
  - status: registered, attended, completed, no_show, cancelled
  - registered_at, completed_at, completed_by (admin)
  - notes

**Models:**
- `InPersonTraining`: Training event management
  - Accessor: getAvailableSpotsAttribute() - calculates remaining capacity
  - Relationships: hasMany(registrations), belongsTo(targetUserGroup), belongsTo(creator)
- `InPersonTrainingRegistration`: User registration tracking
  - Relationships: belongsTo(training), belongsTo(user), belongsTo(completedBy)
- User model extended with:
  - inPersonTrainingRegistrations() relationship

**Student Interface:**
- Browse available trainings (filtered by user group, future dates only)
- Card-based layout showing:
  - Title, description, date/time, location
  - Credit points, available spots
  - Register button or "Jelentkezve" badge
  - Cancel registration button
- My registrations page showing all past and current registrations
- Status badges: Jelentkezve, Teljesítve, Résztvett, Visszavonva, Nem jelent meg
- All text in Hungarian

**Admin Interface:**
- Training list with creation, editing, deletion
- Create form with:
  - Title, description, location
  - Start/end datetime
  - Max participants (optional for unlimited)
  - Credit points to award
  - Target user group filter
- Registrations view per training:
  - List all registered users
  - Action buttons: Mark Completed, Mark Attended, Mark No Show
  - Status tracking
- Mark Completed functionality (FEL-13):
  - Updates registration status and completion timestamp
  - Awards credit points to ALL active licenses automatically
  - Uses CreditPointService.awardPoints() with source_type='in_person_training'
  - Prevents duplicate awards via alreadyAwarded() check
  - Records completion admin via completed_by field
- All text in Hungarian

## Technical Decisions

### History Tracking Pattern
Used **valid_until with null for current** instead of separate tables or is_current flag:
```php
// Close current assignment
TierAssignment::where('user_id', $user->id)
    ->whereNull('valid_until')
    ->update(['valid_until' => now()]);

// Create new assignment
TierAssignment::create([
    'user_id' => $user->id,
    'tier_id' => $validated['tier_id'],
    'assigned_at' => now(),
    'valid_until' => null, // Current assignment
]);
```

**Benefits:**
- Single query to find current tier: `whereNull('valid_until')`
- Complete history preserved automatically
- No synchronization issues with flags
- Natural timeline representation

### Dynamic Capacity Calculation
Implemented as model accessor instead of cached column:
```php
public function getAvailableSpotsAttribute()
{
    if ($this->max_participants === null) {
        return null; // Unlimited
    }

    $registered = $this->registrations()
        ->whereIn('status', ['registered', 'attended', 'completed'])
        ->count();

    return max(0, $this->max_participants - $registered);
}
```

**Benefits:**
- Always accurate (no stale data)
- Simple implementation
- No cache invalidation complexity

### Multi-License Credit Award
When marking training complete, award credits to **all active licenses**:
```php
$licenses = $this->licenseService->getUserLicenses($registration->user_id)
    ->where('status', 'active');

foreach ($licenses as $license) {
    if (!$this->creditPointService->alreadyAwarded($license, 'in_person_training', $registration->training_id)) {
        $this->creditPointService->awardPoints(
            $license,
            $registration->training->credit_points,
            'in_person_training',
            $registration->training_id,
            "Személyes képzés: {$registration->training->title}"
        );
    }
}
```

**Rationale:**
- User may have multiple licenses (e.g., edző + kapusedző)
- Training benefits all active certifications
- Matches overall system design (credits apply to all licenses)
- alreadyAwarded() prevents duplicates if admin clicks twice

### Five-State Registration Model
Instead of simple registered/completed, use granular statuses:
- **registered**: Initial state after sign-up
- **attended**: Admin marks they showed up (doesn't award credits yet)
- **completed**: Training finished successfully → credits awarded
- **no_show**: Registered but didn't attend
- **cancelled**: User cancelled registration

**Benefits:**
- Accurate attendance tracking for reporting
- Admin control over credit award timing
- Prevents accidental credit awards
- Clear audit trail

## Requirements Met

✅ **FEL-08**: Admin can assign tier (keretbesorolás) to users
- Tier assignment page with dropdown per user
- Assignment creates new record and closes previous

✅ **FEL-09**: Tier assignment history is stored
- All assignments preserved with assigned_at and valid_until
- History view shows full timeline per user
- Current tier identified by valid_until IS NULL

✅ **FEL-10**: Tiers can be linked to exam sets and courses (foundation)
- tier_courses junction table created
- Tier model has belongsToMany(Course) relationship
- is_required flag for mandatory content
- Phase 2 will use this for content targeting

✅ **FEL-12**: Students can register for in-person training
- Browse available trainings filtered by user group
- Register/cancel registration
- View my registrations with status
- Capacity tracking prevents over-registration

✅ **FEL-13**: Admin can record in-person training completion
- Create and manage training events
- View registrations per training
- Mark attended, completed, or no-show
- Automatic credit point award on completion
- Credits awarded to all active licenses

## Deviations from Plan

None - plan executed exactly as written.

## Files Changed

**Created (17 files):**
- Migrations: 2 (tier assignments, in-person trainings)
- Models: 4 (Tier, TierAssignment, InPersonTraining, InPersonTrainingRegistration)
- Controllers: 3 (Admin/TierAssignmentController, Admin/InPersonTrainingController, student/InPersonTrainingController)
- Admin Views: 6 (tier assignment index/history/tiers, training index/create/registrations)
- Student Views: 2 (training index, my registrations)

**Modified (3 files):**
- app/Models/User.php - Added tier and training relationships
- routes/admin.php - Added tier and training routes
- routes/student.php - Added training routes

## Commits

| Commit  | Task | Description                                         |
|---------|------|-----------------------------------------------------|
| b05e7c6 | 1    | Create tier assignment schema and models            |
| ae80d52 | 2    | Create in-person training registration system       |
| 7c9abc6 | 3    | Create admin tier management interface              |
| 515b2cf | 4    | Create admin in-person training management          |

## Testing Notes

**Manual verification needed:**

1. **Tier assignments:**
   - Admin: Create tier "NB I" via tiers page
   - Admin: Assign tier to user from tier assignments page
   - Admin: View user's tier history - shows assignment
   - Admin: Change user's tier - previous assignment gets valid_until
   - Verify: History page shows timeline with current/expired badges

2. **In-person training (student):**
   - Admin: Create training with max_participants=5, credit_points=10
   - Student: Visit in-person-trainings - see available training
   - Student: Click "Jelentkezés" - registration created
   - Student: Visit my-training-registrations - see registration
   - Student: Click "Visszavonás" - status becomes cancelled

3. **In-person training (admin):**
   - Admin: View registrations for training
   - Admin: Mark registration "Résztvett" - status updates
   - Admin: Mark registration "Teljesítve" - status updates, credits awarded
   - Verify: CreditPointTransaction created with source_type='in_person_training'
   - Verify: UserLicense.earned_credit_points incremented by 10
   - Admin: Try marking complete again - no duplicate credit (alreadyAwarded check)

4. **Capacity tracking:**
   - Create training with max_participants=2
   - Register 2 users
   - Third user sees "Betelt" message, register button disabled
   - Admin: One registration cancelled
   - Verify: Available spots shows 1, register button enabled again

5. **User group filtering:**
   - Create training with target_user_group_id = "Játékvezetők"
   - Student in different group - training NOT visible
   - Student in "Játékvezetők" group - training visible
   - Admin: Leave target_user_group_id null - visible to all

**Data needed for testing:**
- User groups from 01-02 seeder
- Users with different roles and groups
- Active user licenses (to receive credits)

## Next Phase Readiness

**Unblocks:**
- ✅ Phase 2 content targeting: tier_courses table ready for mandatory content assignment
- ✅ Phase 2 reporting: tier history and training completion data available

**Provides foundation for:**
- ALA-03: Group and tier-based content recommendations
- Phase 2: Tier-specific exam sets
- Phase 2: Mandatory course assignment by tier
- Future: Training attendance reporting
- Future: Credit points by training type analysis

**No blockers or concerns.**

## Performance Considerations

**Database queries:**
- Tier assignment page: 1 query (users with currentTier eager loaded)
- Tier history: 1 query (tierHistory with relationships)
- Training list (student): 1 query (filtered by date, status, group)
- Training list (admin): 1 query (with registrations count)
- Registrations page: 1 query (training with registrations.user)

**Indexes:**
- [user_id, valid_until] on tier_assignments - fast current tier lookup
- [training_id, user_id] unique on registrations - prevents duplicates
- Foreign key indexes created automatically

**Optimization opportunities (future):**
- Cache tier list (rarely changes)
- Paginate tier assignment list (currently 20 per page)
- Add date index on in_person_trainings.starts_at for faster filtering

## UI/UX Highlights

**Hungarian localization:**
- All UI text uses get_phrase() throughout
- Natural Hungarian phrasing:
  - "Keretbesorolás" (tier assignment)
  - "Személyes képzés" (in-person training)
  - "Jelentkezés" (registration)
  - "Teljesítve" (completed)

**Admin workflow simplicity:**
- Tier assignment: One dropdown + button per user row
- Training creation: Single form with datetime-local inputs
- Registration management: One-click status updates
- No separate "assign" screens - inline actions

**Student experience:**
- Card-based training display (responsive grid)
- Clear status indicators (badges with colors)
- Disabled buttons show reason ("Betelt", "Jelentkezve")
- My registrations page shows full history

**Status color coding:**
- Primary (blue): Registered, Scheduled
- Success (green): Completed, Active
- Info (cyan): Attended
- Warning (yellow): No Show
- Secondary (gray): Cancelled, Expired
- Danger (red): Cancelled (where appropriate)

## Architecture Notes

**Service layer integration:**
- InPersonTrainingController uses CreditPointService and LicenseService
- Follows established pattern from 01-05
- Automatic credit award on completion (no manual admin step)

**Model relationships:**
- User → tierAssignments (1:N)
- User → currentTier (1:1, polymorphic via valid_until)
- User → inPersonTrainingRegistrations (1:N)
- Tier → tierAssignments (1:N)
- Tier → courses (N:N via tier_courses)
- InPersonTraining → registrations (1:N)
- InPersonTraining → targetUserGroup (N:1)

**Hungarian translation keys needed:**
Add to language phrase table:
- "Keretbesorolás", "Keretbesorolások"
- "Keret", "Keretek"
- "Személyes képzés", "Személyes képzések"
- "Jelentkezés", "Jelentkezve", "Visszavonás"
- "Résztvett", "Teljesítve", "Nem jelent meg"
- "Betelt", "Szabad helyek"
- "Előzmény", "Hozzárendelte"

---

**Plan status:** ✅ Complete
**Duration:** 8 minutes
**Quality:** Production-ready with manual testing pending
