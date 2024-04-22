
## TV-4.9.8.20240422

Tasks:

    Task-119122 - Feedback pointers
        - Delete blank label entry from labels list
        - Online/offline label for classes, lessons and packages.

Fixes:

    #082743 - Nigeria country missing
    #082510 - Some Content related issues in the platform
    #082496 - The site name and link are not dynamic in the copyright text
    #082407 - Back to top icon overlapped by chat icon
    #081914 - Course reviews page lang data is not available
    #081872 - Buttons are not aligned properly in the email template setup form
    #081863 - Space is not available between the content in view issue detail in RTL
    #081861 - Tick mark and arrow icon issues in RTL mode
    #081844 - Content is not fully visible on the tooltip if it is long on the forum page

## TV-4.9.7.20240417

Tasks:

    Task-119122 - Feedback pointers
        => Update labels for offline sessions option on checkout.
        => Display zero reward points also on the refer and earn page.
        => Help Text button design in admin. Updated color to highlight.
        => Do not display a demo popup if the checkout popup is already open.
        => Remove "Plus" keyword from elearning meta details.
        => Chats - Allow more text file types.
        => Enter classroom icon for online sessions can be updated.
        => In sessions listing, added a round flag to showcase the type of lesson i.e Offline and Online.
        => Remove "Overview" keyword from admin dashboard stats. 

Fixes:

    #082512 - There should be some heading or help text about which image is for what type of device
    #082503 - A few images are not available in Arabic and Spanish languages
    #082502 - The country's identifiers are coming as names in English, Arabic and Spanish languages
    #082499 - Course language names are not available by default
    #082498 - Blog posts are not available but their SEO URLs are available
    #082496 - The site name and link are not dynamic in the copyright text
    #082429 - Space is missing between count and text in the admin dashboard
    #082428 - Report regenerate content is not aligned with other content in sales and settlement reports
    #082427 - Revenues are not coming in currency format in the exported affiliate report
    #082426 - Variables are not rendering correctly on the admin earnings page
    #082381 - Images are not correct when resetting the "services what we offering" content to the default
    #082380 - In the sitemap, the page identifier is coming instead of the name
    #082379 - Records display order is different in language labels exported file
    #082378 - Video content SEO URL is different in the Spanish language
    #082376 - The logo and heading are not proper on the admin reset password page. Also the sub-heading is not relevant
    #081873 - The table row line is not coming if there is only one language selected in the price tab
    #081846 - Question comment count alignment is incorrect on the question detail page
    #081747 - Banner content alignment is incorrect in the blog listing page in RTL

## TV-4.9.6.20240412

Tasks:

    NA

Fixes:

    #082561 - Unable to delete blog categorie(s) that do not have any blog post linked with them
    #082500 - The empty mailto link is available on the admin email address
    #082403 - Processing message is shown twice
    #082376 - The logo and heading are not proper on the admin reset password page. Also the sub-heading is not relevant
    #082375 - Records display order is different in the app labels exported file
    #082373 - A category is attached by default with a newly added blog post
    #082369 - The blog post "added date" is not coming in the exported file
    #082364 - The global commission history option is not available in commission settings
    #082357 - Warnings are coming after adding random details on general settings > third-party APIs
    #082282 - Course tags are not coming properly in the course approval request detail
    #082280 - The “Netherlands Antilles” country icon is not available
    #082279 - Packages are also coming in classes listing if search with teacher name in the keyword field
    #082278 - The delete option is coming with the newly added teach language media
    #082276 - If adding a slash after the domain in the external page field, the frontend URL is incorrect
    #082273 - A random video title is coming after adding new video content
    #082272 - A random image is coming by default with the newly added blog post
    #082242 - Day and months labels not converting into other languages.
    #082165 - Column sequence is not the same in the exported file of states
    #082164 - Discount and reward points help text is coming always when the teacher provides issue resolution
    #082154 - Tutor lsting not coming properly as per the parameters defined.
    #081998 - The warning is coming when the teacher is deleting message attachment
    #081995 - The amount is coming incorrect in notification after reward points are redeemed
    #081913 - Twitter's old logo is coming in the emails
    #081911 - Random biography is coming when viewing the learner details in admin panel
    #081910 - Content is not coming properly on the Apply to Teach page
    #081877 - A deprecated error is coming on the price filter on the teacher and course listing
    #081875 - Add loader when teacher and affiliate doing registration
    #081866 - The tags sequence is different in the forum listing and detail page
    #081842 - The user is unable to apply reward points when booking a course from the favorite course page
    #081747 - Banner content alignment is incorrect in the blog listing page in RTL


## RV-4.2 (18-03-2024)

Features:

	- Affiliate module
	- Offline Sessions with Geo Location Search
	- Refer and earn reward points module
	- Export features for all modules in admin
	- Lesson cancellation fee to teacher and admin
	- Group Chats: Chats for group classes/package
    - Admin earnings txn per lesson/class/course

Enhancements:

    - Admin Theme
	- Two Way Syncing Google Calendar
	- Zoom with and without ISV
	- Updated copyright signatures
	
Fixes:

	#080240 - Getting Grabbled words on the certificate in case of emojis and Chinese letters
	#076734 - The blog category name is not coming in the latest blog section of the homepage if only its identifier is added
	#080188 - Dashboard pages showing 404 with lang code settings
	#073877 - Apply to teach page is not working with Arabic language
	#079674 - Replacement variable's values are not converting in emails
	#079487 - Showing error if teacher name is added in different language
	#079339 - Blog listing should be in descending order for Admin under Blog Post section
	#079336 - Pagination issue on teacher listing page
	#079327 - Spanish content not rendering properly on checkout
	#078959 - Unnecessary spacing for FAQs in IOS devices
	#078478 - A random banner image showing when creating a new group class
	#078407 - Content block background image is not manageable
	#078403 - Inactive FAQs are still visible on the apply to teach page
	#078110 - Course videos alignment is not correct
	#077990 - Special character are not rendering properly on home search
	#077535 - timezone undefined from js
	#077435 - Kindly remove the Zoom meeting tool and related things from the platform
	#076807 - video popup issue for mobile fixed
	#076810 - To remove cookies dependency from language change and to fix issue with disabling cookies preferences
	#076806 - To re-direct the learner to the orders sections, specifically, when the payment is made via Bank Transfer
	#076623 - No further action can be performed when Sub Admin logins without Admin Dashboard permission
	#076668 - Teacher profile page is loaded partially
	#076619 - 404 on wallet payment with subscription


## TV-4.9.5.20240314

Tasks:

    NA

Fixes:

    #081258 - Content is overlapping if the content is more in the lesson plan listing
    #080210 - Teacher and admin are getting an amount on learner class cancellation when a class is purchased with 0 amount using a reward discount
    #081261 - The save button position is not correct in the personal info tabs
    #080861 - The button's position is incorrect in the class and package language setup form
    #081319 - Restore icon is missing in tags.
    #081233 - Icons are not visible on the user panel in Firefox browser
    #081228 - The teacher is unable to add a group class.
    #081213 - The edit button is not working for an address containing the" ' " Character in it.
    #081176 - The popup size is big when scheduling lessons from the payment success page
    #081175 - More learner details should come in the popup on the class meeting page
    #081174 - Affiliate users can comment and report forum questions
    #081173 - Page lang data is not coming on teacher qualification, forum comment and lesson stats pages
    #081172 - No content is coming when resetting content to the default of affiliate content block
    #080992 - Search should work without the address after removing the address from the cross icon
    #080985 - The design is not correct on the lesson/class meeting page on 1440*900, 1366*768, and 1280*800 resolutions
    #080982 - The map zoom level should be the same when adding and editing an address
    #080970 - The lesson plan view popup size changes to bigger when opening after attaching/changing the lesson plan
    #080969 - The “Action on” column is not visible when taking action on an escalated issue
    #080962 - Add loader when doing learner/teacher registration and login
    #080946 - Design-related issues in the mobile portrait and landscape mode in the lesson booking process
    #080939 - Spacing is not equal from heading top and bottom in the course notes popup
    #080883 - Teacher calendar date row position is not correct
    #080874 - The cross icon size is bigger in the address field in the teacher and class listing
    #080871 - The previous style popup comes when the user uploads a profile picture
    #080864 - The search fields size is not the same as other search forms in the refer and earn page
    #080853 - The login and SIgnup buttons are not displayed at the correct location in the IOS device.
    #080804 - A) For an affiliate user, the Fatbit Company details and copyright claim is displayed on the dashboard page. (B) The background color for the affiliate user profile is not consistent as for other frontend users.
    #080790 - The save button position is incorrect in the address setup form
    #080716 - A fatal error occurs when the admin clicks on the Google credential authorisation link
    #080601 - The date time is not coming as per the admin timezone in all the emails which are going to the admin
    #080558 - The UI involving curved boundaries of the table listing is distorted for the Arabic language selection.
    #080171 - Group Chat order of different classes in a package for different platform languages is not identical.
    #080993 - The submit button position is not on the right side when providing a lesson rating
    #081318 - The playback option is not coming on the lesson/class which is autocompleted
    #081317 - Website general details are not getting saved in Chinese language using auto-translate
    #081316 - Affiliate commission should come in money format in the notification
    #081271 - Warning and fatal errors are coming on the cron page on subscription renewal
    #081171 - A horizontal scrollbar is coming on some of the teacher's dashboard page
    #080213 - Need to change the price filter logic on teacher and course listing in frontend
    #079044 - Improve offline session filter design on teachers and classes pages
    #080989 - Repeat event meetings are not removed from the user calendar upon changing the ownership - fixed(need to check once with repeated synced event)
    #080377 - 2-way synching cron should be modified - in progress
    #080598 - The session count on the Affiliate report is not updating - inprogress
    #080567 - The group chat search is not working for the names specified on the language pages as it is working for the identifiers on the general tab. - in progress
    #078977 - While giving a rating in the RTL, the star count is displayed incorrectly
    #081392 - The joining time on the affiliate refer and earn page of a user signed up from their referral link is displayed differently from the timezone selection by the affiliate user.
    #081424 - A fatal error is displayed to the user while reporting a question on the forum page. 
    #074373 - Arabic site page Scrolled horizontally to last position When the user Copy paste content in the description field of Course and Forum Question
    #081449 - The price slider filter design is not proper in RTL mode and also, the price slider is not working correctly in RTL mode 
    #081463 - Common issues related to RTL and design
    #081461 - Alignment issues in RTL mode
    #081459 - Now tooltip position is correct in the RTL but not correct in the LTR
    #081458 - Tick mark and arrow icon issues in RTL
    #081462 - A few content is not manageable from labels


## TV-4.9.4.20240312

Tasks:

    NA

Fixes:

    #081213 - The edit button is not working for an address containing the" ' " Character in it. 
    #080993 - The submit button position is not on the right side when providing a lesson rating
    #080992 - Search should work without the address after removing the address from the cross icon
    #080989 - Repeat event meetings are not removed from the user calendar upon changing the ownership
    #080988 - The rescheduling lesson popup heading is not correct and in some cases heading is not available
    #080986 - Design issues on 1440*900, 1366*768, and 1280*800 resolutions
    #080985 - The design is not correct on the lesson/class meeting page on 1440*900, 1366*768, and 1280*800 resolutions
    #080984 - Show an error message when the user opens the offline lesson/class meeting source
    #080982 - The map zoom level should be the same when adding and editing an address
    #080979 - The button overlaps over the sidebar in the teacher's biography
    #080978 - The bottom border is coming on some of the popups
    #080977 - There is extra space on the top section in lesson/class/course checkout popup
    #080974 - Reduce the minimum height if there are fewer languages in the price setup
    #080973 - The technology partner label is not coming on the teacher registration steps page
    #080972 - Lang tabs should be disabled when adding class and package
    #080970 - The lesson plan view popup size changes to bigger when opening after attaching/changing the lesson plan
    #080962 - Add loader when doing learner/teacher registration and login
    #080946 - Design-related issues in the mobile portrait and landscape mode in the lesson booking process
    #080941 - Extra space is coming due to the header in the schedule section on the teacher detail page
    #080939 - Spacing is not equal from heading top and bottom in the course notes popup
    #080868 - The lecture preview popup design is not correct
    #080864 - The search fields size is not the same as other search forms in the refer and earn page
    #080863 - There is no option to close the popup of question comments if no record is found
    #080803 - The language name is not coming as per the notification language in the Google meeting for the teacher
    #080800 - The learner can place the order if the reward points min value is greater and the learner applies less than this reward points on the order whole amount
    #080790 - The save button position is incorrect in the address setup form
    #080722 - Unable to scroll classes and packages pages after switching to lang tabs in the setup form
    #080720 - A fatal error occurs when a new user tries to synch the Google Calendar
    #080609 - Change the "refer and earn" menu icon in the user and affiliate panel
    #080598 - The session count on the Affiliate report is not updating.
    #080594 - A horizontal scrollbar is coming on the user addresses tab
    #080582 - The notification sent to the base user who shared the referral code is in the language selected as the platform language by the second user,
    #080567 - The group chat search is not working for the names specified on the language pages as it is working for the identifiers on the general tab.
    #080554 - (1) The suggested text for the Notifications icon is not displayed in the Arabic language. (2) The success message that is displayed to the user after copying the address, affiliate referral code, and the refer and earn code is not manageable from the adm
    #080377 - 2-way synching cron should be modified
    #080210 - Teacher and admin are getting an amount on learner class cancellation when a class is purchased with 0 amount using a reward discount
    #078977 - While giving a rating in the RTL, the star count is displayed incorrectly.


## TV-4.9.3.20240306

Tasks:

    NA

Fixes:

    #080887 - “Already Have An Account? Sign In” The Same text is displayed 2 times on the Become an Affiliate page.
    #080884 - The help text position is not correct in the reported issue detail and resolution popup
    #080883 - Teacher calendar date row position is not correct
    #080880 - The meeting page link is coming on the offline lesson on the teacher dashboard
    #080878 - Improve the design of the popup when attaching lecture resources
    #080877 - The popup size is big when booking a free trial. There is no gap from the top and bottom
    #080874 - The cross icon size is bigger in the address field in the teacher and class listing
    #080872 - The login and registration popup heading is not coming in the center
    #080871 - The previous style popup comes when the user uploads a profile picture
    #080863 - There is no option to close the popup of question comments if no record is found
    #080862 - Tooltips are not coming properly on the notifications page
    #080831 - Search and clear buttons should come along with search fields on the learner/teacher packages page
    #080804 - A) For an affiliate user, the Fatbit Company details and copyright claim is displayed on the dashboard page. (B) The background color for the affiliate user profile is not consistent as for other frontend users.
    #080799 - The reward points checkbox remains selected if a discount coupon is applied after the reward points
    #080798 - For an affiliate user, a 404 error is displayed on the Apply to Teach page.
    #080793 - Profile picture upload functionality is not working correctly on teacher registration steps
    #080791 - A warning is coming when a user sends a message to a specific user
    #080790 - The save button position is incorrect in the address setup form
    #080730 - Order discount label is not coming on the issue detail of package and normal class
    #080722 - Unable to scroll classes and packages pages after switching to lang tabs in the setup form
    #080717 - Selected site language is not coming active/selected in the admin panel
    #080699 - The background UI of the Affiliate user's dashboard is not consistent as for other front-end users which are learners and teachers.
    #080609 - Change the "refer and earn" menu icon in the user and affiliate panel
    #080598 - The session count on the Affiliate report is not updating.
    #080590 - The loader is not coming in the Google Analytics section, earlier it was coming
    #080585 - For a Package, if no learner has booked the package and the start time has passed but the package page is opened for the teacher with an edit button displayed on the page, the teacher can edit and save the package with a different time and date.
    #080584 - Learners can place lesson and class orders with Zoom unverified teacher
    #080582 - The notification sent to the base user who shared the referral code is in the language selected as the platform language by the second user,
    #080567 - The group chat search is not working for the names specified on the language pages as it is working for the identifiers on the general tab.
    #080562 - There is extra spacing while selecting a course category as the root category in the side action window.
    #080558 - The UI involving curved boundaries of the table listing is distorted for the Arabic language selection.
    #080554 - (1) The suggested text for the Notifications icon is not displayed in the Arabic language. (2) The success message that is displayed to the user after copying the address, affiliate referral code, and the refer and earn code is not manageable from the adm
    #080381 - Home Page Slider Language Specific Image removed when All Languages Image is changed
    #080377 - 2-way synching cron should be modified
    #080349 - The existing user is not getting a Zoom verification email when he try to connect with zoom from his dashboard
    #080346 - The learner is unable to book an offline lesson, subscription, class or package with Zoom tool
    #080343 - Newly registered learners are unable to book lessons/classes even though the selected meeting tool is other than Zoom
    #080213 - Need to change the price filter logic on teacher and course listing in frontend
    #080210 - Teacher and admin are getting an amount on learner class cancellation when a class is purchased with 0 amount using a reward discount
    #079674 - Replacement variable's values are not converting in emails.
    #078833 - The colour of the addresses tab text should be grey in the account settings
    #078714 - The keyword filter is not working based on the state name
    #077939 - The alignment of the detailed view of the question asked on the Discussion Forum page is improper.
    #076807 - The youtube video it is not working properly / not optimized for the mobile devices.
    #076217 - Need to fix the 'Enter' functionality in the messaging module 

## TV-4.9.2.20240222

Tasks:

    NA

Fixes:

    #080599 - Show time along with the date when admin views the reported issue detail
    #080591 - An error message is coming if the offline module is disabled on runtime by the teacher or admin and the teacher saves the class/package as online
    #080588 - If the user has 0 reward points then the page heading is not coming
    #080562 - There is extra spacing while selecting a course category as the root category in the side action window.
    #080377 - 2-way synching cron should be modified
    #080267 - There is no gap between the buttons in the message page search form
    #080265 - A warning is coming when the learner trying to book a cancelled class/package
    #080223 - The border-radius is not correct on some fields and buttons in teacher registration
    #080221 - Default pin related functionality should be improved on the Google Map
    #080211 - Show the learner default address in the address field if it's added by the learner
    #080141 - After clicking the message icon respective chat is not open by default if the language code is coming in the URL
    #080110 - Affiliate user type is coming learner in the exported file of users
    #080012 - The link opens in the iframe if add a link in faq content and its target is the same page
    #079985 - Fatbit company details are not aligned as per the RTL orientation.
    #079903 - The values removed from listings are not coming when viewing the record details
    #079674 - Replacement variable's values are not converting in emails.
    #079658 - Buttons and fields alignment in dashboard filters are not correct.
    #079032 - Admin should not be able to deactivate country and state if it is used anywhere
    #078959 - Unnecessary spacing for FAQs in IOS devices.
    #078714 - The keyword filter is not working based on the state name
    #078452 - A deleted user rating is not considered in the teacher's average rating in his profile
    #077939 - The alignment of the detailed view of the question asked on the Discussion Forum page is improper.
    #076807 - The youtube video it is not working properly / not optimized for the mobile devices.

## TV-4.9.1.20240215

Tasks:

    Task-116783 - Two Way Syncing Google Calendar
    Task-116974 - 2-way Syncing - Development task

Fixes:

    #080377 - 2-way synching cron should be modified
    #080376 - A meeting slot is not shown to the learner on our platform if he creates a meeting on Google Calendar
    #080271 - Admin can change the course refund request status multiple times
    #080267 - There is no gap between the buttons in the message page search form
    #080265 - A warning is coming when the learner trying to book a cancelled class/package
    #080248 - Google meeting slot is not creating on the user calendar, earlier it was working
    #080246 - Google Calendar got unsynced by default and Google Meeting is not created after the booking of lesson and class due to this
    #080245 - The teacher is unable to edit the class and package without changing the datetime
    #080240 - Getting Grabbled words on the certificate in case of emojis and Chinese letters
    #080222 - Set the "end session duration" setting minimum value to 1
    #080212 - Update the label as "percent" term is coming twice and "miles" text not coming in another label
    #080188 - Dashboard pages showing 404 with lang code settings.
    #080177 - The select box texts on the admin panel do not have an identical style and format of the texts throughout the platform.
    #080158 - The Settlements page, Admin Earnings page and Admin Earning stats on the Admin Dashboard are displaying incorrect data
    #080110 - Affiliate user type is coming learner in the exported file of users
    #080029 - The price and net amount are different in issue detail if a single order has multiple items
    #080022 - There should be an option to copy the address on the user lesson/class pages
    #080021 - The address format is different on the user class, lesson listing and package checkout popup
    #080009 - Teacher-based search is not working in the class orders
    #079994 - The calendar icon is not present on all the search sections where date selection functionality is present throughout the platform consistently.
    #079989 - (1) The count of lessons, classes, and courses sold has the word "sold" which is not manageable from the admin panel.
    #079970 - For a Group Class/Package Classes having their name different from that of an identifier, the keyword search is not displaying the details on the Admin Panel.
    #079966 - There is no information displayed along with the Group Classes/Package Classes regarding the session type that can be Online/Offline.
    #079903 - The values removed from listings are not coming when viewing the record details
    #079900 - A warning is coming when the teacher is adding/editing a class and his offline module is inactive due to no address
    #079658 - Buttons and fields alignment in dashboard filters are not correct.
    #079032 - Admin should not be able to deactivate country and state if it is used anywhere
    #079022 - The group chat name is coming which is set in general tab, not changing even after changing the site language
    #079014 - Learners and teachers can access lesson and class meeting pages from notifications and emails
    #078960 - Close icons for the popups are not displayed in the landscape view. The same in the Ipad also
    #078948 - The "Select" label while selecting the Class type is not manageable from the Admin Panel as it is for the Address beside it.
    #078944 - Multiple issues related to RTL with respect to calendars on the front end.
    #078835 - The next button on addresses is not working correctly on run time when the bank payout is inactive
    #078587 - The user can send a message and delete the attachment if the message thread is open and the learner cancels the class
    #078492 - The date is not changing on the “report generated on” label for the first time
    #078449 - The UI while updating the Admin Profile picture is not displayed properly.
    #078131 - On settlement reward points should not go to the referrer and referee if an issue is reported on the referee's first lesson/class
    #077939 - The alignment of the detailed view of the question asked on the Discussion Forum page is improper.
    #077535 - Timezone undefined
    #076807 - The youtube video it is not working properly / not optimized for the mobile devices.
    #076217 - Need to fix the 'Enter' functionality in the messaging module 

## TV-4.9.0.20240201

Tasks:

    Task-115778 - Zoom Updates
    Task-117489 - Affiliate Module

Fixes:

    #079903 - The values removed from listings are not coming when viewing the record details
    #079901 - Instead of a different colour, we can show the default tag with the default address
    #079896 - Help text is coming along with the heading when admin views the issue detail
    #079828 - Admin Commission on the order detail pages is displayed in percentage.
    #079817 - The "Address not found" error occurs when adding a new address
    #079815 - A fatal error occurs when saving state language data
    #079812 - Learners are also getting searched in the teacher performance report
    #079674 - Replacement variable's values are not converting in emails.
    #079658 - Buttons and fields alignment in dashboard filters are not correct.
    #079487 - Showing error if teacher name is added in different language.
    #079350 - To create a separate tab for the featured blogs on the blogs page(Front End)
    #079339 - Blog listing should be in descending order for Admin under Blog Post section
    #079041 - The user should not be able to delete the used address
    #079032 - Admin should not be able to deactivate country and state if it is used anywhere
    #079031 - State names and codes should not be duplicated on a country basis
    #079022 - The group chat name is coming which is set in general tab, not changing even after changing the site language
    #079020 - Warnings are coming on order details if open class and package checkout on different tabs and try to place both types of order
    #079012 - If the offline module is disabled on runtime by the teacher or admin then the class and package get saved as online and no error message is coming
    #079002 - The “end lesson duration” setting is accepting negative values
    #078985 - The footer section dropdown in portrait mode on mobile devices is not displaying the content correctly.
    #078983 - Availability popup displaying abruptly on the Teacher's detail profile page.
    #078981 - The address field name is different in the listing and setup form
    #078980 - There is a slider present on the order detail page which is redundant in the portrait mode in both IOS and Android mobile web browsers
    #078979 - The zip code is coming incorrect for some addresses
    #078978 - While in portrait mode, the About Teacher detail section is displayed with an incorrect icon.
    #078976 - Multiple RTL alignment issues while adding a Group Class and Package Classes.
    #078962 - Multiple issues related to address on the order detail page for a offline session booking.
    #078953 - For resolution 1280*800, the calendar Icon and the date are overlapping with no spacing amongst them
    #078952 - The type of session for free trials is not specified to the leaner.
    #078948 - The "Select" label while selecting the Class type is not manageable from the Admin Panel as it is for the Address beside it.
    #078942 - Multiple issues while adding an address of a teacher.
    #078838 - A fatal error is coming on the class listing after saving the deleted address in the class setup
    #078827 - In country listing country order is based on name and in states country order is based on identifier
    #078587 - The user can send a message and delete the attachment if the message thread is open and the learner cancels the class
    #078553 - The status column value is coming as Yes/No instead of Active/Inactive in the user's exported file
    #078545 - The success message is coming and no data is getting imported when the English lang code is wrong in the import file
    #078543 - No need to show the fake path when importing labels and app labels
    #078511 - The loader, message and pie chart position should be vertically and horizontally centred
    #078493 - Show a common help text for the discount coupon and reward points on lesson, class and course cancellation
    #078492 - The date is not changing on the “report generated on” label for the first time
    #078486 - The top course categories count does not match with records for the "all" filter
    #078455 - Some of the issues related to UI and UX in admin panel
    #078449 - The UI while updating the Admin Profile picture is not displayed properly.
    #078292 - There is a different date search functionality present on the GDPR Requests page compared to other pages on the Admin Panel where Search functionality is available.
    #078285 - There is no page lang data available for the order detail page
    #078174 - No warning message is displayed to the Sub-Admin while performing editing permission with read-only permission.
    #077844 - Multiple issue related to Home Page Slides Module.
    #077803 - The second level of Blog Category is disapearing from the listing but exists in the platform.
    #077802 - The style of table is displayed differently on the Content Blocks as compared to the other pages where such functionality is present on the platform
    #077732 - The alignment of edit, delete, and preview icons is not displaying properly.
    #076668 - Teacher profile page is loaded partially. 

## TV-4.8.5.20240116

Tasks:

    Task-115471 - UAT Pointers - Offline Classes Module
        - Auto complete offline sessions with the end sessions settings.
        - Common setting for enable/disable instead of separate settings of class and lesson

Fixes:

    #079336 - Pagination issue on teacher listing page.
    #079327 - Spanish content not rendering properly on checkout. 
    #078697 - Addresses option is not available for the learner in account settings 
    #078838 - A fatal error is coming on the class listing after saving the deleted address in the class setup 
    #078894 - The address type values are incorrect in the address setup 
    #078895 - Space is not coming after the comma in the address fetched from Google map 
    #078892 - The service type filter name is incorrect in the classes, lesson and packages search section 
    #078835 - The next button on addresses is not working correctly on run time when the bank payout is inactive 
    #078644 - For cases involving redeeming of reward points, a successful purchase by using reward points, and a refund of the reward points, the type is mentioned the same as "Points Used" 
    #078814 - The success message is not correct when adding the new state and address 
    #078813 - The popup title is incorrect when viewing the address in the user management 
    #077832 - There is no Autofill language translation button or checkbox for converting English Language text to Arabic language button while editing or entering text in the Page Language Data section
    #078959 - Unnecessary spacing for FAQs in IOS devices. 
    #077832 - There is no Autofill language translation button or checkbox for converting English Language text to Arabic language button while editing or entering text in the Page Language Data section 
    #078830 - Active/inactive value is not changing on the toggle change of the offline session 
    #078714 - The keyword filter is not working based on the state name 
    #078642 - The user is unable to Redeem the Reward Points if the Reward Point Minimum Use is set to more than the points earned by the user 
    #078549 - The error message is not relevant when importing the .xls file 
    #078545 - The success message is coming and no data is getting imported when the English lang code is wrong in the import file 
    #078481 - The total classes this month count and completed classes total and this month's count does not match the records 
    #078299 - Multiple issues while searching for a user through the search filter on the Admin Panel.
    #078285 - There is no page lang data available for the order detail page 
    #078292 - There is a different date search functionality present on the GDPR Requests page compared to other pages on the Admin Panel where Search functionality is available 
    #078206 - The Page heading of the Users page is not manageable from the Admin Panel when the page identifier is edited from the Page Language Data
    #078203 - For read-only permissions granted to a sub-admin, the action buttons are not hidden on the admin panel. 
    #078198 - The next and last page icon orientations are displayed incorrectly for pages where pagination is present. 
    #078178 - The style and font size of the Course Description is not the same as other data in the Courses detail on the Courses and Approval Requests page under Manage Courses. 
    #079070 - While adding or deleting a new entry on the Teacher's Accents page, the same entry is getting updated on the Teaching Level, Learner Ages, Lesson Includes, and Test Preparation pages 
    #077876 - Content is not coming in the format it added in the testimonial listing 
    #078965 - The checkbox is displaying an incorrect view for the check symbol in RTL throughout the platform.
    #079048 - Unable to check records without address if once the address is added to offline session filter 
    #079047 - The popup heading is incorrect when viewing the address on the class detail page 
    #078956 - The Address detail which is clickable on the Tutor's detail page can have some improvements 
    #078942 - Multiple issues while adding an address of a teacher 
    #078974 - Image dimensions missing on CMS pages and other places
    #078199 - The page continuation icons present along with the pagination are displayed as clickable but are not in actuality 
    #079041 - The user should not be able to delete the used address
    #079042 - Offline session help text on classes listing is coming same as coming on the teacher listing 
    #079037 - Show address icon under actions on lesson and class listing in learner and teacher panel 
    #079034 - The offline sessions settings tab title is incorrect 
    #079033 - Show the address detail on the order detail in the admin panel 
    #079014 - Learners and teachers can access lesson and class meeting pages from notifications and emails 
    #079003 - The “Mark lesson complete” option is coming after the start time of the session 
    #079002 - The “end lesson duration” setting is accepting negative values 
    #078999 - Warnings are coming on the class and package detail page if the attached address is deleted
    #079012 - If the offline module is disabled on runtime by the teacher or admin then the class and package get saved as online and no error message is coming 
    #079000 - The offline session is coming as online session after the subscription renewal 
    #078981 - The address field name is different in the listing and setup form 
    #079006 - In manage users > addresses, the zip code is not coming 
    #077803 - The second level of Blog Category is disappearing from the listing but exists in the platform
    #078195 - There is an inconsistency while saving the text contents of language labels which are displayed under Caption on the Language Label page
    #078458 - A few extra columns are coming in group classes exported file
    #078548 - The latest imported app labels are coming at the end
    #078553 - The status column value is coming as Yes/No instead of Active/Inactive in the user's exported file
    #078710 - The identifier column is not coming in the state listing
    #078833 - The colour of the addresses tab text should be grey in the account settings
    #078893 - The error message is not relevant if a user does not add the country in account settings
    #078948 - The "Select" label while selecting the Class type is not manageable from the Admin Panel as it is for the Address beside it.
    #078550 - Menus are coming in the bottom bar on the admin login page on mobile
    #078543 - No need to show the fake path when importing labels and app labels
    #078939 - The position of the Biography label on the front end is not as per RTL when the Arabic language.  
    #078827 - In country listing country order is based on name and in states country order is based on identifier
    #078976 - Multiple RTL alignment issues while adding a Group Class and Package Classes  
    #078998 - An extra comma is coming after the session duration in the order details
    #079004 - My wallet date filters are not working correctly as other date records are also coming
    #078995 - The lesson completed notification link is incorrect  
    #078990 - In the package page if filters are applied and after that saving the lang tab data then all the records are coming instead of filtered records
    #078607 - The action column should not come if the sub-admin doesn't have respective module permission
    #079031 - State names and codes should not be duplicated on a country basis
    #079032 - Admin should not be able to deactivate country and state if it is used anywhere
    #079023 - The latest purchased packages are coming at the end in the learner panel
    #079015 - Show reward discount on the reported issue detail in the admin panel 
    #078174 - No warning message is displayed to the Sub-Admin while performing editing permission with read-only permission.
    #077812 - Show values in different columns in content block, payment method and currency management pages
    #077942 - After searching and editing any data entry, the searched content does not display results as on other pages on the platform
    #078080 - For read-only permission granted to a sub-admin, the status icons are not viewed as blurred and non-clickable throughout the platform.
    #078403 - Inactive FAQs are still visible on the apply to teach page
    #078479 - Sub-admin can regenerate the stats on the settlement page with none permission
    #077990 - Special character are not rendering properly on home search
    #079017 - If the course module is inactive then course data should not come in Google Analytics section
    #078127 - Functionality and UI issues in the admin orders module
    #078176 - Multiple UI related issues while adding/editing the Link Category for a Blog Post on the Admin Panel. 
    #078448 - The Group Chats for the package classes are displayed to the learner even if the payment is not completed
    #079048 - Unable to check records without address if once the address is added to offline session filter
    #079038 - The offline tag is not aligned properly with the class language in the listing
    #079037 - Show address icon under actions on lesson and class listing in learner and teacher panel
    #079013 - Improve the design of order detail on the learner panel
    #078989 - "You have already availed the Free Trial" text in exceeding the button area in portrait view in Ipad mini.
    #078976 - Multiple RTL alignment issues while adding a Group Class and Package Classes.
    #078970 - The border-radius of the “sync Google calendar” button should be as other buttons
    #078965 - The checkbox is displaying an incorrect view for the check symbol in RTL throughout the platform.
    #078961 - Company details and Copyright information is not aligned properly in portrait mode
    #078958 - The menu icon is hidden in the landscape view. (Samsung Galaxy A31 (Black) and iPhone 11)
    #078953 - For resolution 1280*800, the calendar Icon and the date are overlapping with no spacing amongst them
    #078951 - (a)
    #078944 - Multiple issues related to RTL with respect to calendars on the front end.
    #078940 - The warning symbol suggesting the teacher has not set the availability calendar is missing the exclamation mark as it is there for LTR
    #078939 - The position of the Biography label on the front end is not as per RTL when the Arabic language.
    #078938 - The suggestion text corners are visible while selecting from a select box.
    #078935 - The column for date and Txn Id are not aligned as per in the windows
    #078934 - Suggestion texts are slightly darker on the Mac system compared to the window system
    #078712 - There should be more gap between the lecture title and its duration when previewing the lecture
    #078987 	Classes listing fluctuates when hovering over the class detail 

## TV-4.8.4.20231229

Tasks:

    Task-113515 - Admin Help Desk - Labels Data Updates

Fixes:

    #078869 - Language Page Data reset to default content button not working.
	#078587 - The user can send a message and delete the attachment if the message thread is open and the learner cancels the class
	#078585 - The user can delete the attachment sent in messages after 1 minute from the defined settings
	#078559 - Lesson plan attach, change and remove options are not coming on the unscheduled/completed lesson meeting page
	#078557 - Add a gap between the class name and date on the message page
	#078556 - The "emails is mandatory" Label is not manageable from the admin panel
	#078552 - Message goes to another user when sending the message from my teacher listing
	#078535 - The unread message email is getting triggered to no email address of a deleted user
	#078532 - On the learner panel, the enter classroom button is coming on some of the cancelled classes
	#078530 - The deleted group chat unread messages count is coming on the message icon
	#078529 - Group chats are coming in which no message is sent when filtering unread messages
	#078528 - Deleted attachment DateTime is coming in the message listing
	#078514 - Special characters are not rendering correctly in the tutor request listing
	#078513 - The date filter design is incorrect for top lesson/class languages, and top course categories
	#078511 - The loader, message and pie chart position should be vertically and horizontally centred
	#078499 - Lesson stats rescheduled and cancelled exported file column names do not match with the admin panel
	#078497 - Add display order for lesson/class top languages and teacher performance in alphabetic order
	#078493 - Show a common help text for the discount coupon and reward points on lesson, class and course cancellation
	#078492 - The date is not changing on the “report generated on” label for the first time
	#078489 - Payment methods are different in order listing and detail page after order payment by admin
	#078486 - The top course categories count does not match with records for the "all" filter
	#078483 - All month's entry is not coming in the sign-up graph
	#078482 - It is not mentioned in the statistics graph that commission is coming
	#078479 - Sub-admin can regenerate the stats on the settlement page with none permission
	#078478 - A random banner image showing when creating a new group class.
	#078473 - One record does not consist of the keyword when searching with the “386” keyword in class orders
	#078469 - The total orders count is incorrect if the course module is inactive
	#078463 - The lesson order net amount is incorrect for one record in the exported file
	#078456 - The “Requested On” column value is not the same in course requests and course refund requests exported file
	#078455 - Some of the issues related to UI and UX in admin panel
	#078450 - The top class/lesson languages section design is not coming properly when the course module is inactive
	#078448 - The Group Chats for the package classes are displayed to the learner even if the payment is not completed.
	#078428 - In every chat, the user is displayed with their name highlighted in random colors
	#078422 - The total order tile link is not correct in the admin dashboard
	#078407 - Content block background image is not manageable.
	#078405 - Warning and fatal errors are coming on the cron page
	#078403 - Inactive FAQs are still visible on the apply to teach page.
	#078302 - The location of the Export CSV button is not as per the new Admin Theme.
	#078300 - There is an inconsistency on the export button while hovering after performing the export.
	#078291 - There is an inconsistency in the color and style of the labels on the order details page.
	#078284 - Sub-admin can access the teacher performance page without permission
	#078282 - The "Clear" functionality is not working on the package orders page
	#078281 - Sub-admin can approve and decline the bank transfer transaction with read-only permission
	#078215 - The white color as the Footer Inverse Color is not visible to the admin on the Theme Management page.
	#078204 - The addresses button does not redirect sub-admin anywhere in the platform when read-only permission is given to them. But as it is read-only, the address tab should be displayed to the sub-admin
	#078201 - Sub-admin is displayed with the Page Warning and Recommendation texts even with none permission from the Admin.
	#078192 - The States exported file name is not coming correct
	#078191 - Deleted group chats also come up when searching with the teacher's name
	#078190 - A fatal error occurs when teacher/learner views lesson plan on the lesson meeting page
	#078183 - The icon "log into the profile" does not allow access to the sub-admin when only read-only permission is granted by the admin but is clickable.
	#078180 - The same information is displayed to the Admin on the slide window as in the information columns.
	#078176 - Multiple UI related issues while adding/editing the Link Category for a Blog Post on the Admin Panel.
	#078174 - No warning message is displayed to the Sub-Admin while performing editing permission with read-only permission.
	#078169 - There is a scroll bar present on the admin login page even though the content on the page is minimal.
	#078131 - On settlement reward points should not go to the referrer and referee if an issue is reported on the referee's first lesson/class
	#078130 - The copyright label position is not correct in the learner and teacher panel
	#078127 - Functionality and UI issues in the admin orders module
	#078126 - Payment methods are active when the order amount is 0 after applying both discount coupon and reward discount
	#078098 - The Export button is not displayed on the Course Categories page as is displayed on other pages on the Admin Panel.
	#078082 - For read-only permission granted to a sub-admin related to the Page Language Data and Robots Txt, both these pages are not displayed until some other module's permission is granted from their subsequent parent menus.
	#078081 - For read-only permission granted to a sub-admin of States, the Add button and Action button are displayed even if they are non-clickable.
	#078080 - For read-only permission granted to a sub-admin, the status icons are not viewed as blurred and non-clickable throughout the platform.
	#078079 - There is an inconsistency related to the displaying of the help suggestion box for the English and Arabic language.
	#078078 - Sub-Admin is unable to view the contents of the page and a warning message is displayed on the screen instead when read only permission is granted by the Admin to the sub-admin.
	#078042 - Group chat should get deleted if a class or package is cancelled due to no booking
	#078041 - After adding a course in Arabic language, the lang code is not coming in the URL
	#078040 - The Fatal errors and warnings are coming on the cron page
	#077990 - Special character are not rendering properly on home search
	#077989 - Group chats are available for learners when they place the class or package unpaid bank transfer order
	#077988 - Group chats are still coming on the teacher panel after package cancellation by the teacher
	#077946 - There are multiple locations on the admin Panel where a slider view is present which inhibits the view of complete details on the page
	#077945 - There are multiple data entries under the title column on the Video Content page where the text accompanied by the continuation dots are displayed with a question mark symbol
	#077944 - The alignment of the status button, edit button, and edit button are not placed in symmetry throughout the platform.
	#077942 - After searching and editing any data entry, the searched content does not display results as on other pages on the platform.
	#077940 - The status button for updating the status of States is not working
	#077909 - If the payment method is inactive then its value is not coming in the gift card orders exported file
	#077908 - Learner class ID is coming on teacher wallet transaction on class cancellation by learner
	#077897 - DateTime format is different in the forum all questions page in the admin panel
	#077875 - Course refund decline comment is coming in email if admin enters the comment and after that approves the request
	#077872 - The classes icon is not visible in the group classes listing in the admin panel
	#077868 - Learner is getting the reward points refund after he cancels the lesson, class and course
	#077866 - Special characters are not allowed in Card Name at the time of checkout
	#077845 - The UI of the "Reset Editor Content To Default" button is not proper. Furthermore, its label is also not manageable.
	#077829 - The labels, save changes button, Autofill button. checkbox, and the text entry in the Arabic language selection throughout the platform are not aligned as per RTL.
	#077815 - Auto completed lesson and class are coming as ended by the learner
	#077812 - Show values in different columns in content block, payment method and currency management pages
	#077802 - The style of table is displayed differently on the Content Blocks as compared to the other pages where such functionality is present on the platform
	#077799 - The suggestion text on Navigation Link Setup page is not user friendly for a non technical user.
	#077797 - The warning message while saving none of the allowed class slots is not manageable combined under a single label
	#077787 - The Admin is able to add multiple Display Orders with the same count while defining the sequencing of links in the Navigation section on the Admin Panel
	#077782 - Issue Reported Options when disabled are not draggable but speaking languages are draggable for the same operation performed
	#077781 - There is drag and drop functionality present along with the search bar.
	#077779 - The alignment of column names and row data entries is not displaying properly on Lessons Include page under Teacher Preferences on the Admin Panel.
	#077775 - There is inconsistency while saving the video content as the data entry slider pop-up closes on its own after saving the first page details and not for languages pages
	#077773 - Class start and end DateTime are not coming as per the admin timezone in order details
	#077765 - There is no pagination for the Page Language Data page
	#077760 - After performing an action successfully on a reported question, the side window popup is not closing
	#077754 - While updating images for desktop, mobile and ipad, If the images are already uploaded and admin clicks on the update button, warning messages should not be displayed.
	#077752 - Text translation functionality is missing in the forum report reasons page
	#077747 - There is no warning message being displayed on the page as there is for other pages lying under teacher preferences
	#077746 - The error message is not coming after submitting the form if enter an invalid API key for the fixer API
	#077741 - The Test Preparation page heading is not manageable from the Admin Panel
	#077734 - The processing loader is not coming when sending a message to teacher for the first time
	#077732 - The alignment of edit, delete, and preview icons is not displaying properly.
	#077719 - There is no distinction on the basis of colour changes on the save buttons as it is on other buttons throughout the admin panel
	#077535 - Timezone undefined
	#077435 - Kindly remove the Zoom meeting tool and related things from the platform
	#077417 - Results are not coming up correctly when searching with the “reward” keyword on wallet page
	#077414 - “View order id” is not coming as the link when viewing the lesson, class, package order detail
	#076668 - Teacher profile page is loaded partially.
	#073877 - Apply to teach page is not working with Arabic language.

## TV-4.8.3.20231212

Tasks:

    task-113827 - Design Integration- Offline Classes
    task-112289 - Offline Sessions | Address Management - Admin Dashboard
    task-112378 - Offline Sessions | Address Management - Users Dashboard
    task-112996 - Offline Sessions | Group classes
    task-112994 - Offline Sessions | Checkout Management 
    task-113290 - Radius Search | Offline Sessions
    task-115471 - UAT Pointers - Offline Classes Module

Fixes:

    #078110 - Course videos alignment is not correct.
    #078096 - The details under the Account column on the Withdraw Requests page are displayed in a continuous manner rather than starting in a new line for a specific data entry on the Admin Panel.
    #078094 - The info/warning icon present alongside the page description, when clicked displays the processing popup continuously without closing on the Admin Panel.
    #078092 - If a teacher has not uploaded any certificates while applying as a teacher, then the text "Certificate" is displayed under the Uploaded Certificate column on the Teacher Request Page.
    #078090 - For a user applying to teach, the label "Signing up for Teacher" is not colored or highlighted as in the previous versions of the platform on the Users page under Manage Users on the Admin panel.
    #078089 - The location of the Action Form is not displayed at the correct location as in the previous versions of the platform.
    #078087 - The borders of the select box containing Take Action and text box containing Admin Comments are not visible to the admin while resolving the escalated issue by a learner
    #078086 - For read-only permission granted to a sub-admin, both Edit and Delete buttons are non-clickable for Media but are still displayed to the sub-admin.
    #078084 - For read-only permission granted to a sub-admin of Page Language Data, there is an Action column present on the page for read-only permission which is redundant.
    #078081 - For read-only permission granted to a sub-admin of States, the Add button and Action button are displayed even if they are non-clickable.
    #077990 - Special character are not rendering properly on home search
    #077861 - Change the description of course earnings as the order ID is coming
    #077802 - The style of table is displayed differently on the Content Blocks as compared to the other pages where such functionality is present on the platform
    #077755 - There is an inconsistency while saving data in the Arabic language as at some locations the data entry follows RTL while at others it follows LTR
    #077738 - There is no change overview for the mouse when hovered over the movable listing icon
    #077732 - The alignment of edit, delete, and preview icons is not displaying properly.
    #077719 - There is no distinction on the basis of colour changes on the save buttons as it is on other buttons throughout the admin panel

## TV-4.8.2.20231129

Tasks:

    NA

Fixes:

    #077872 - The classes icon is not visible in the group classes listing in the admin panel
    #077850 - The payment gateway response is not visible properly in the admin side order detail
    #077841 - The location of the Add New and Export buttons are not placed at the locations as per the mirror image of the same when the language selection of the platform is English.
    #077839 - The spacing among the editing page labels is improper in the Arabic language selection of the platform.
    #077837 - The close icon is not placed proportionally in the Arabic language selection for the platform wherever the content editing functionality is present throughout the platform.
    #077833 - The orientation of the page contents is not the mirror image of the page when the platform selection is English throughout the platform.
    #077830 - While entering text in the Arabic language, the text is entered at a different location rather than at a pointed one through the mouse
    #077776 - The mouse pointer is changing the view for the areas where image uploading is not valid.
    #077772 - When admin disables both the contact banner and the contact left section, the data input section should be displayed more centrally than it is right now.
    #077768 - The helping text font for formatting the emails is too large
    #077763 - The status button for default currency is non clickable but it is displayed as clickable similar to clickable icons.
    #077744 - The alignment of "Preference Title" in the English language when the admin panel language is selected as Arabic is not placed properly
    #077726 - The scheduled lesson which is not joined by anyone is completed using the auto-complete
    #077723 - Class is marked completed for the learner but not for the teacher after auto-completion of the class
    #077710 - Lesson and class are getting auto-completed on the basis of start time instead of end time
    #077657 - The dropdown arrow should not be visible when only one currency and langauge is enabled
    #077576 - Apple login callback shows 404 if lang code settings is enabled.
    #077535 - Timezone undefined
    #077435 - Kindly remove the Zoom meeting tool and related things from the platform
    #077419 - The “Click here” link should be highlighted in the error message when user doing login without email verification
    #077417 - Results are not coming up correctly when searching with the “reward” keyword on wallet page
    #077416 - Lessons/classes are not coming in the listing after canceling the same
    #077414 - “View order id” is not coming as the link when viewing the lesson, class, package order detail
    #077408 - The Google Analytics section is coming twice on the admin dashboard page
    #077406 - The popup style is different on the admin earnings report page
    #077395 - The identifier column should come before the title column in the issue report options page
    #077394 - The blog post title is coming in the listing although it's not been added
    #077392 - Reward discount is considered in the subscription amount in subscription wallet balance maintain email
    #077302 - Chat listing remaining selected after closing the thread using cross icon
    #077300 - Deprecated error messages are coming on the video content page in the admin panel
    #076846 - Issues related to Special Characters
    #076832 - Email notification is also going with 0 unread messages if the sent attachment is deleted by the sender
    #076807 - The youtube video it is not working properly / not optimized for the mobile devices.
    #076668 - Teacher profile page is loaded partially.
    #076617 - The datetime format is different in gift card orders listing in the admin panel
    #076229 - Cross icon does not appear to delete the sent attachment to the user in the Chat window
    #076217 - Need to fix the 'Enter' functionality in the messaging module
    #074771 - Site stops working when another language is set Default and English is disabled
    #074640 - The export option is not coming on the app labels, discount coupon and commission pages
    #074638 - Price search should work on the currently selected currency if the currency is changed from base currency to another
    #074591 - Column names are not coming the same as the admin panel in the exported files
    #074589 - Plus(+) sign is not coming along with the dial code in the countries exported file
    #074499 - Notification should come to the users when reward points are credited after registration and settlement
    #074478 - Reward points are getting used round off if their value is more than the order amount
    #074466 - Reward points should be credited to the referrer and referee on session completion settlement
    #074465 - Referrer and referee are getting reward points on the first free trial lesson order
    #074436 - Help text should come with all the fields in the referral settings
    #074310 - Admin earning report permission is not available for sub admin
    #074020 - The teacher is able to download other user message attachment
    #074017 - Learner/Teacher is able to download other user lesson plan attachment
    #073877 - Apply to teach page is not working with Arabic language. 

## TV-4.8.1.20231109

Tasks:

    task-110120 - 	Admin Theme | V4.2

Fixes:

    bug-076984 - The blog post slug is not deleted from the SEO URL after deleting the blog
    bug-076969 - Date time is not coming as per the admin timezone in Forum Reported Questions listing
    bug-076968 - Message listing UI is not proper in the unread message email
    bug-076966 - Chat is not active in the listing when opening it from the email
    bug-076951 - The “Maximum Teacher Requests Per User” setting should be shifted to common/system settings
    bug-076950 - The column name is incorrect in the reported questions listing
    bug-076949 - Admin is unable to export courses meta tags as syntax error is coming
    bug-076944 - The learner is able to use the negative reward points in the checkout
    bug-076943 - The user is able to redeem more than available reward points
    bug-076833 - Multiple emails with the same content are going to the receiver if unread messages are in personal and group chat
    bug-076832 - Email notification is also going with 0 unread messages if the sent attachment is deleted by the sender
    bug-076831 - Warnings are coming on the cron page when the unread message notification setting is on
    bug-076806 - To re-direct the learner to the orders sections, specifically, when the payment is made via Bank Transfer.
    bug-076805 - The latest subscriptions should come first on the learner and teacher panel
    bug-076804 - After deleting the attachment its name still comes in the chat listing
    bug-076782 - The DateTime format is different in the message thread
    bug-076734 - The blog category name is not coming in the latest blog section of the homepage if only its identifier is added
    bug-076669 - The question language name is coming along with the user name in all question listing
    bug-076640 - Nothing happens when clicking on the upload file button of course image
    bug-076617 - The datetime format is different in gift card orders listing in the admin panel
    bug-074644 - The user is able to apply reward points if the “Enable Referral Rewards” setting is off
    bug-074603 - Zoom Update - To mark the session as completed automatically if the user joins the session from the mobile app
    bug-074504 - The order amount is incorrect on subscription renewal if reward points were applied to the subscription order
    bug-074503 - The user is able to use reward points at checkout with increased “Reward Point Minimum Use” setting
    bug-074502 - The user is able to share referral link via email with an invalid email address
    bug-074500 - Issues related to content in refer and earn module
    bug-074499 - Notification should come to the users when reward points are credited after registration and settlement
    bug-074487 - Transaction records should not come if reward points are not used during the purchase
    bug-074478 - Reward points are getting used round off if their value is more than the order amount
    bug-074463 - Teacher-paid and admin earnings are calculated on the discounted amount on lesson/class cancellation
    bug-074399 - Meta tag export files display all detail that is not in the listing
    bug-074311 - The end date filter is not working on the admin earning report
    bug-073982 - The back button is not working correctly in account settings if the bank payout is inactive
    bug-073486 - Few Issues related to emails template content 

## TV-4.8.0.20231101

Tasks:

    task-113827 - Design Integration- Offline Classes
    task-112289 - Offline Sessions | Address Management - Admin Dashboard
    task-112378 - Offline Sessions | Address Management - Users Dashboard
    task-112996 - Offline Sessions | Group classes
    task-112994 - Offline Sessions | Checkout Management 
    task-113290 - Radius Search | Offline Sessions

Fixes:

    bug-076847 - Need to correct the redirection of Course's review section
    bug-076846 - Issues related to Special Characters
    bug-076845 - New Teacher preferences not getting added
    bug-076842 - Issue with timezone settings under admin users module
    bug-076810 - To remove cookies dependency from language change and to fix issue with disabling cookies preferences
    bug-076806 - To re-direct the learner to the orders sections, specifically, when the payment is made via Bank Transfer.
    bug-076803 - Warnings are coming when the user tries to create the withdrawal request
    bug-076783 - The message menu does not become active when its page is open
    bug-076702 - Lessons Subscription is expired on the bases of Date only
    bug-076668 - Teacher profile page is loaded partially.
    bug-076623 - No further action can be performed when Sub Admin logins without Admin Dashboard permission
    bug-076619 - 404 on wallet payment with subscription.
    bug-074641 - Active status is coming instead of Expired status in subscription orders exported file
    bug-074631 - Identifier is coming in the video content listing but the title is coming in the exported file
    bug-074630 - The category name is coming in the exported file but not coming in the faq category listing
    bug-074584 - The column sequence is not same as the admin panel in teacher and course reviews files
    bug-074575 - Records are not coming in the same order as the admin panel in the labels exported file
    bug-074449 - Wallet credit notification is not coming to learner and teacher on cancellation
    bug-074407 - The page is scrolling when clicking on copy url icon on refer and earn page
    bug-074388 - The “Updated on” column value is coming incorrect in case the request status is pending
    bug-074387 - Account details should come in one column in the withdrawn request exported file
    bug-074364 - Course detail is coming wrong when viewing the transaction detail
    bug-074359 - Two transactions are coming in the admin earning report after class cancellation by the learner
    bug-074358 - The cancellation fee is not going to admin when the learner cancels the lesson
    bug-074311 - The end date filter is not working on the admin earning report
    bug-074309 - Variables are not rendering correctly in the admin earning report
    bug-074290 - The Featured column is missing in the export file for Blog Category
    bug-074234 - Some of the records data is not matching in the sales and settlement report exported file
    bug-074233 - The rewards column is not coming in the sales report exported file
    bug-074230 - "NA" is coming instead of "Free trial" in lesson orders exported file
    bug-074196 - Message icon redirect Link is wrong on the home page
    bug-074050 - Teacher is not able to set lesson prices of more than 9999.99
    bug-074017 - Learner/Teacher is able to download other user lesson plan attachment
    bug-073982 - The back button is not working correctly in account settings if the bank payout is inactive 

## TV-4.7.7.20231013

Tasks:

    task-113515 - Admin Help Desk - Labels Data Updates.

Fixes:

    bug-076067 - The meeting name is incorrect on the Jitsi meeting tool
    bug-074995 - ERROR WHILE REPORT REGENERATION
    bug-074773 - Language/Currency Switch Not visible when only 1 Language and Currency is Active
    bug-074771 - Site stops working when another language is set Default and English is disabled
    bug-074644 - The user is able to apply reward points if the “Enable Referral Rewards” setting is off
    bug-074643 - get-badge-counts() function is called twice on user dashboard pages
    bug-074642 - The learner should get the reward points back if the teacher cancels the lesson or class
    bug-074641 - Active status is coming instead of Expired status in subscription orders exported file
    bug-074638 - Price search should work on the currently selected currency if the currency is changed from base currency to another
    bug-074633 - The course category name is coming in the admin panel but not coming in the exported file
    bug-074632 - Redirect URL of Apple Login generated with 'http' instead of 'https'
    bug-074631 - Identifier is coming in the video content listing but the title is coming in the exported file
    bug-074630 - The category name is coming in the exported file but not coming in the faq category listing
    bug-074603 - Zoom Update - To mark the session as completed automatically if the user joins the session from the mobile app
    bug-074597 - Wallet payment method is coming when payment methods are getting disabled
    bug-074596 - Reward points value is not coming in the order detail in the admin panel
    bug-074593 - Identifier is coming in the testimonial listing but user name is coming in the exported file
    bug-074591 - Column names are not coming the same as the admin panel in the exported files
    bug-074590 - The video content and course languages module name is coming incorrect in the export history
    bug-074589 - Plus(+) sign is not coming along with the dial code in the countries exported file
    bug-074586 - The sequence of modules in the type filter should be correct on the export history page
    bug-074584 - The column sequence is not same as the admin panel in teacher and course reviews files
    bug-074575 - Records are not coming in the same order as the admin panel in the labels exported file
    bug-074570 - Subcategories and featured columns are coming in the course sub-category exported file
    bug-074539 - Module name and filter value are incorrect in the export history when exporting teacher preferences
    bug-074520 - The column name is coming as “Teacher name” instead of “Learner name” in the course refund exported file
    bug-074507 - Teacher wallet transaction comments should be relevant in case of lesson/class cancellation
    bug-074506 - The learner is getting a refund without adjusting reward points on a class cancellation by the teacher
    bug-074505 - The learner is getting a refund without adjusting reward points on a course cancellation
    bug-074504 - The order amount is incorrect on subscription renewal if reward points were applied to the subscription order
    bug-074503 - The user is able to use reward points at checkout with increased “Reward Point Minimum Use” setting
    bug-074502 - The user is able to share referral link via email with an invalid email address
    bug-074501 - Help text should be there for WhatsApp and Telegram social share
    bug-074500 - Issues related to content in refer and earn module
    bug-074499 - Notification should come to the users when reward points are credited after registration and settlement
    bug-074488 - The user should be able to add multiple email addresses with the help of a comma
    bug-074487 - Transaction records should not come if reward points are not used during the purchase
    bug-074480 - Gross sales and rewards amounts are coming incorrect when reward points applied to course order
    bug-074479 - Reward points amount is not adjusted in the admin earning after course settlement
    bug-074478 - Reward points are getting used round off if their value is more than the order amount
    bug-074477 - Reward points refund is coming multiple times on the course order
    bug-074474 - A fatal error is coming when the admin adds/edits the course category and subcategory
    bug-074468 - The net total is coming incorrect in the lessons, classes and courses orders listing
    bug-074467 - All the orders are coming when viewing package order from the order detail page
    bug-074464 - Referrer and referee are getting reward points on the first gift card and wallet orders
    bug-074463 - Teacher-paid and admin earnings are calculated on the discounted amount on lesson/class cancellation
    bug-074449 - Wallet credit notification is not coming to learner and teacher on cancellation
    bug-074448 - Column sequence should be the same in the exported file as per the admin panel
    bug-074443 - Reward points redeem option should be there for teacher and learner
    bug-074434 - The minimum value should be 0 for reward points on registration and the first purchase
    bug-074433 - Referrer's own name is coming in the purchase reward points transaction description
    bug-074414 - The date and time format is not correct in the referrals listing
    bug-074413 - The referrer and referee are not getting reward points on teacher registration
    bug-074412 - The gap is not coming below the search button if no record is available
    bug-074411 - Open the same popup as Facebook, WhatsApp and Twitter when sharing referral link using Telegram
    bug-074410 - A warning is coming when sharing referral links using email and the “enable referral rewards” setting is turned off
    bug-074409 - The user is able to change the referral code on refer and earn page
    bug-074407 - The page is scrolling when clicking on copy url icon on refer and earn page
    bug-074406 - Tooltips are coming twice when hovering over WhatsApp, Facebook and Twitter icons
    bug-074405 - Warnings are coming when sending an email without any email address and with an invalid email address
    bug-074400 - In Export history, filter column display teacher id when admin search data with teacher name
    bug-074399 - Meta tag export files display all detail that is not in the listing
    bug-074398 - Delete Record text is not implemented in the Export file from Forum taq
    bug-074389 - Only the downloaded column should come in the listing and the status filter should not come
    bug-074388 - The “Updated on” column value is coming incorrect in case the request status is pending
    bug-074387 - Account details should come in one column in the withdrawn request exported file
    bug-074385 - The ID column is not there in the withdraw request exported file
    bug-074383 - The featured column is not there in the users exported file
    bug-074382 - The verified column value is coming datetime instead of yes and no
    bug-074381 - The exported file name should be meaningful
    bug-074376 - In All Questions By default, only Portuguese Questions appear in the listing even if Portuguese data is not filtered
    bug-074373 - Arabic site page Scrolled horizontally to last position When the user Copy paste content in the description field of Course and Forum Question
    bug-074370 - Status filter is not available to filter data accordingly on Forum Tag in Admin Panel
    bug-074367 - On every svg icon change, the platfrom shows broken links
    bug-074365 - The fixer API after configuration doesnot work.
    bug-074364 - Course detail is coming wrong when viewing the transaction detail
    bug-074363 - Admin earnings pagination per page count is not working as per the setting
    bug-074362 - The listing layout is not correct if no record found after the search
    bug-074359 - Two transactions are coming in the admin earning report after class cancellation by the learner
    bug-074358 - The cancellation fee is not going to admin when the learner cancels the lesson
    bug-074357 - A warning is coming when a learner cancels the lesson or teacher cancel the booked class
    bug-074356 - The statistics graph is coming empty for course commission and total sign-ups
    bug-074353 - Rupee, euro etc symbols are not rendering correctly in the exported file
    bug-074352 - "Teacher request" is coming instead of "all orders" in export history when exporting all orders
    bug-074351 - In the Export File General title appears for package and group classes
    bug-074344 - Order id is not coming in the format as coming in the admin panel
    bug-074320 - Display Language Column in All Question listing or remove the language field from the search filter
    bug-074317 - Question Added on, Comment added on date-time does not come as per Admin timeZone in All Questions
    bug-074312 - The export history menu is not coming if only CSV export module permission is given
    bug-074311 - The end date filter is not working on the admin earning report
    bug-074309 - Variables are not rendering correctly in the admin earning report
    bug-074308 - No Records are appearing in Reported Questions in the admin panel
    bug-074307 - No Records are appearing in Requested Tag in the admin panel
    bug-074296 - The back button is missing in the Blog Subcategory listing and the user jumps on the Main category when changing the listing order in Subcategory
    bug-074295 - In Place of the Featured Column Sub Category column appears in the .csv file when downloaded from the Blog Sub-category page
    bug-074292 - The Featured column is missing in the admin panel in the Blog Subcategory listing
    bug-074290 - The Featured column is missing in the export file for Blog Category
    bug-074234 - Some of the records data is not matching in the sales and settlement report exported file
    bug-074233 - The rewards column is not coming in the sales report exported file
    bug-074231 - The course column is not coming in the teacher performance exported file
    bug-074230 - "NA" is coming instead of "Free trial" in lesson orders exported file
    bug-074223 - Some of the column headings is coming incorrect in the gift card orders exported file
    bug-074222 - The date time is not coming as per the admin timezone in the gift card orders listing
    bug-074221 - All the records are getting exported after filtering the record in class orders
    bug-074220 - The amount column is not coming in the subscription orders listing
    bug-074219 - The status column is not coming in all orders exported file
    bug-074208 - No. Of Counts does not decrease on the receiver side when the sender deletes his attachment message
    bug-074205 - Email Notification functionalty is not working for Unread message
    bug-074204 - When the sender deletes the attachment then an empty message with the name and date-time is displayed on the chat window
    bug-074203 - Highlight the listing of a group chat and personal Chat which is currently open in the detail section
    bug-074201 - Group Chat doesn't remove from the Chat page when the tutor cancels his own Group Class
    bug-074200 - A Cancel Success toast message does not appear on the screen when a tutor cancels the Group class
    bug-074198 - No. of message Count appears 2 when the user sends content with an Attachment in a single message
    bug-074197 - According to the Site language updation, the group class title is not updating in the tutor listing
    bug-074196 - Message icon redirect Link is wrong on the home page
    bug-074155 - User is not able to see the full name of the group in a tooltip when the mouse pointer hovers over the chat listing
    bug-074050 - Teacher is not able to set lesson prices of more than 9999.99
    bug-074021 - The deprecated error is coming in the latest blog section of the homepage
    bug-074019 - The teacher is able to attach/change/remove lesson plans with another teacher lesson/class
    bug-074018 - The teacher is able to download other user experience attachment
    bug-074017 - Learner/Teacher is able to download other user lesson plan attachment
    bug-074016 - Learner/Teacher is able to view attached lesson/class plan of other users
    bug-073982 - The back button is not working correctly in account settings if the bank payout is inactive
    bug-073919 - Home page top subjects are coming according to the sold count.
    bug-073918 - Language is changeing to English automatically.
    bug-073877 - Apply to teach page is not working with Arabic language.
    bug-073486 - Few Issues related to emails template content
    bug-073485 - The forum question comment link is not working correctly in the frotend question listing
    bug-073435 - Blue screen is coming in the mobile browser if admin log in to any user profile 

## RV-4.1.2 (16-10-2023)

Features:

    - Jitsi(JAAS) a new Meeting Tool
    - VdoCipher integration for course

Enhancements:

    - Updated policies for FB app updates
    - Fixes for mobile API zoom showing web login when joining meeting
    - Updated translator language code to lower case
    - Browse Tutors Background image can be updated from CMS section

Fixes:

    bug-073919 - Home page top subjects are coming according to the sold count. 
    bug-073918 - Language is changeing to English automatically. 
    bug-073486 - Few Issues related to emails template content 
    bug-073877 - Apply to teach page is not working with Arabic language. 
    bug-074245 - The icons are blurry once uploaded on the platform
    bug-074365 - The fixer API after configuration doesnot work. 
    bug-074367 - On every svg icon change, the platfrom shows broken links
    bug-074771 - Site stops working when another language is set Default and English is disabled
    bug-074773 - Language/Currency Switch Not visible when only 1 Language and Currency is Active 
    bug-074854 - More Courses on Course Detail Page Generate Invalid URL in case of Special Characters 
    bug-075488 - Courses on Teacher Details Page Generate Invalid URL in case of Special Characters 
    bug-075467 - Terms and condition link is not updating. 
    bug-075280 - Login Protected functionality issue on the header pages 
    bug-076217 - Need to fix the 'Enter' functionality in the messaging module 
    bug-076273 - My teacher's listing is not coming and a continuous loader is coming query update
    bug 076271 - Time is not coming as per the learner timezone in the messaging, notification and wallet screen
    bug-075907 - Showing errors in headers and footers on 404 pages
    bug-075984 - Special characters are not rendering properly in meta listing headings. 
    bug-076284 - Class settlement is not getting done if report an issue on the lesson with the same ID 
    bug-076098 - The teacher should receive a system notification if the student is scheduling the lesson at the time of chekout
    bug-076461 - Home-> Icon in the footer menu is showing Home text
    bug-076217 - Need to fix the 'Enter' functionality in the messaging module
    bug-076229 - Cross icon does not appear to delete the sent attachment to the user in the Chat window
    bug-076205 - Course search is not working when language code is coming in the URL 
    bug-075177 - Relevant error messages are not coming if Google Analytics related settings are incorrect
    bug-075301 - Notes take a random language When the user adds on a free trial lesson from the video call page
    bug-075591 - The Google Analytics section design is not correct on the admin dashboard page
    bug-075173 - The event is not recorded for booking and confirm order 
    bug-075264 - User is not able to book lessons with a Wallet payment
    bug-075174 - UI and spelling issues related to Google Analytics blocks
    bug-075178 - The data does not match on the admin dashboard and Google Analytics dashboard
    bug-075250 - A warning is coming for a teacher record in favorite teacher's listing

## RV-4.1.1 (12-09-2023)

    - Zoom meeting tool version upgrade
    - Google Analytics 4 version upgrade
    
## TV-4.7.6.20231013

Fixes:

    bug-076067 - The meeting name is incorrect on the Jitsi meeting tool

## TV-4.7.5.20231011

Fixes:

    bug-076513 - The error message is not coming when vdocipher live setting is yes and teacher uploads the course preview video and lecture video
    bug-076067 - The meeting name is incorrect on the Jitsi meeting tool
    bug-075521 - Warnings are coming if upload a bigger size file for course preview video and lecture video
    bug-075718 - The course preview video is not coming and the lecture video is coming after deleting video from vdocipher panel
    bug-076098 - The teacher should receive a system notification if the student is scheduling the lesson at the time of chekout
    bug-076461 - Home-> Icon in the footer menu is showing Home text
    bug-076217 - Need to fix the 'Enter' functionality in the messaging module
    bug-076229 - Cross icon does not appear to delete the sent attachment to the user in the Chat window

## TV-4.7.4.20231006

Fixes:

    bug-076067 - The meeting name is incorrect on the Jitsi meeting tool
    bug-076248 - The teacher is able to upload 50 MB above video file for preview and lecture video
    bug-076284 - Class settlement is not getting done if report an issue on the lesson with the same ID
    bug-075718 - The course preview video is not coming and the lecture video is coming after deleting video from vdocipher panel 
    bug-075585 - The teacher is able to submit the course for approval after deleting the course preview video 
    bug-076098 - The teacher should receive a system notification if the student is scheduling the lesson at the time of chekout. 
    bug-076205 - Course search is not working when language code is coming in the URL 
    bug-075521 - Warnings are coming if upload a bigger size file for course preview video and lecture video

## TV-4.7.3.20230926

Fixes:

    bug-076098 - The teacher should receive a system notification if the student is scheduling the lesson at the time of chekout
    bug-075585 - The teacher is able to submit the course for approval after deleting the course preview video
    bug-076067 - The meeting name is incorrect on the Jitsi meeting tool
    bug-076113 - Remove the view details anchor tag from the code level
    bug-076114 - The notification and message icon and count design stand incorrect in the header
    bug-075576 - Some of the buttons are not fully visible in the course video preview
    bug-075587 - Improve the UI of uploaded video in the lecture setup
    bug-076068 - The info message position changes after the validation message
    bug-075984 - Special characters are not rendering properly in meta listing headings
    bug-075522 - applied 100mb condition for videos only
    bug-075488 - Courses on Teacher Details Page Generate Invalid URL in case of Special Characters
    bug-075467 - Terms and condition link is not updating
    bug-075894 - Warnings are coming when joining a session using the Jitsi meeting tool
    bug-075907 - Showing errors in headers and footers on 404 pages
    bug-075737 - Sometimes lecture video is not showing on the course preview and completion pages
    bug-075593 - removed course preview video

Enhancements:

    task-113103 updated policies for FB app updates
    task-99646 Mobile API zoom showing web login when joining meeting

## TV-4.7.2.20230915

Fixes:

    bug-075738 - A fatal error occurs when booking a lesson and the Jitsi meeting tool is selected for the session
    bug-075593 - Videos are not deleted from vdocipher panel if the teacher deletes the course
    bug-075280 - Login Protected functionality issue on the header pages
    bug-075711 - A warning is coming instead of a valid error message if upload lecture video and the course module is disabled
    bug-075177 - Relevant error messages are not coming if Google Analytics related settings are incorrect
    bug-075578 - Mention the video upload file size and allowed extension for better clarity - remove the last line mentioned in the screenshot
    bug-075482 - The order amount is not coming round off when admin doing the unpaid order payment 
    bug-075590 - Course preview video and lecture video are uploaded on vdocipher but not coming on the teacher course setup
    bug-075521 - Warnings are coming if upload a bigger size file for course preview video and lecture video
    bug-075301 - Notes take a random language When the user adds on a free trial lesson from the video call page
    bug-075706 - The Lecture Video plays again automatically after the end time of the video on the course preview page
    bug-075718 - The course preview video is not coming and the lecture video is coming after deleting video from vdocipher panel
    bug-075581 - Page not found is coming in the admin panel when clicking on the course preview video link
    bug-075522 - A fatal error occurs sometimes when uploading more than 2MB of video
    bug-075591 - The Google Analytics section design is not correct on the admin dashboard page
    bug-075484 - Validation is not working when clicking on the "save & next" button
    bug-075520 - The error message format is incorrect when uploading an invalid extension file for the course preview video
    bug-075585 - The teacher is able to submit the course for approval after deleting the course preview video 
    bug-075588 - The Lectures duration is not coming on the course detail page
    bug-075715 - Error is coming on video preview after uploading the video to the folder
    bug-075480 - Vdocipher spelling is incorrect in the admin panel settings
    bug-075467 - Terms and condition link is not updating.
    bug-075488 - Courses on Teacher Details Page Generate Invalid URL in case of Special Characters
    bug-075065 - Admin sub menus are not highlighting on a few internal pages. 
    bug-074995 - ERROR WHILE REPORT REGENERATION
    bug-074450 - Course image mandatory validation message should come below the field
    bug-074854 - More Courses on Course Detail Page Generate Invalid URL in case of Special Characters
    bug-075738 - A fatal error occurs when booking a lesson and the Jitsi meeting tool is selected for the session
    bug-074702 - No error or warning on joining lesson when Jitsi Private Key is Invalid
    bug-074096 - A warning in response is coming but it does not display on the screen when a user joins jitsi meet tool with an invalid credential

## TV-4.7.1.20230904

Features:

    - Jitsi(JAAS) a new Meeting Tool
    - VdoCipher integration for course

Fixes:

    bug-075264 - User is not able to book lessons with a Wallet payment
    bug-075177 - Relevant error messages are not coming if Google Analytics related settings are incorrect
    bug-075280 - Login Protected functionality issue on the header pages

## TV-4.7.0.20230824

Features:

    - Jitsi(JAAS) a new Meeting Tool
    - VdoCipher integration for course


## TV-4.6.1.20230830

Fixes:

    - bug-075173 - The event is not recorded for booking and confirm order 
    - bug-075177 - Relevant error messages are not coming if Google Analytics related settings are incorrect
    - bug-075174 - UI and spelling issues related to Google Analytics blocks
    - bug-075178 - The data does not match on the admin dashboard and Google Analytics dashboard
    - bug-075178 - today filter removed from google analytics search filters
    - bug-075250 - A warning is coming for a teacher record in favorite teacher's listing


## TV-4.6.0.20230824

Features:

    - Zoom meeting tool version upgrade
    - Google Analytics 4 version upgrade


## TV-4.4.0.20230706

Features:

    - Jitsi(JAAS) a new Meeting Tool
    - Refer and earn reward points module
    - Switch for universal google analytics
    - Export features for all modules in admin
    - Lesson cancellation fee to teacher and admin
    - Group Chats: Chats for group classes/package
    - Admin earnings txn per lesson/class/course

## RV-4.1.0 (12-06-2022)

Features:

    - Login with Apple Account
    - Google Tag Manager Settings
    - Tutor Online & last seen status
    - Featured Teachers functionality
    - Hourly Prices for Teach Languages
    - Admin Manageable Languages Prices
    - Mobile Applications Supported
    - Lesson-space Session Recording
    - Globalisation of Currency formats
    - Microsoft Text Translator API
    - Auto Currency conversion(Fixer API)
    - Auto Meta tags for Teachers/Classes/Packages
    - Discussion Forum Module

Enhancements:

    - Blog post listing new design
    - Admin Settings Re-arrangement
    - Front-end DateTime format updates
    - Auto deletion of Old Sent emails log
    - User Redirection to Same Page post Login
    - Multiple Alerts & Notifications Management
    - UI/UX improvements and Bug fixes

## RV-4.0.0 (03-04-2022)

Features:

    - Admin->Course categories management
    - Admin->Certificate templates management
    - Admin->Course approval requests management
    - Admin->Courses listing with preview
    - Admin->Course orders listing
    - Admin->Refund requests management
    - Tutor Resources management
    - Course creation by teachers
    - Course curriculum creation
    - Course pricing and settings management
    - Course preview after creation
    - Course searching on frontend
    - Course listing & details
    - Course booking by learner
    - Course tutorial
    - Notes management by learners for purchased courses
    - Download resources attached to a course
    - Course completion and certificate generation
    - Course cancellation and refund to learner
    - Courses stats management
    - Courses SEO management

Enhancements:

    - Home page updates
    - Tutor dashboard design updates
    - Admin->Categorized content blocks management
    - Notifications updated to display multiple alerts
   
## RV-3.0.0 (28-06-2022)

Features:

    - Bank Transfer Payment Method
    - One on One Lesson Subscription
    - Group Class Packages
    - Scheduling in Order Flow
    - Multiple Lessons Scheduling
    - Theme Management

Enhancements:
   
    - Complete Yo!Coach platform has been refactored and upgraded to follow industry standard coding practices.
    - Settlement reports have been added to view the refunds, commission and teacher payouts.
    - Admin theme has been uplifted and the UI/UX has been improved by categorizing the features in the relevant menu.
    - Details regarding transactions, users and time have been added in order listing.
    - More details on the admin dashboard have been provided for a summarized view.
    - Group classes images as thumbnails and banners have been added in group classes for an aesthetic view.
    - Classes and lessons are now segregated as different entities for transactions and report purposes.
    - Email templates have been updated with new one’s introduced at various triggers.
    - Learners can also withdraw money from the wallet in case a balance is available.
    - Teacher & Group Class Search Filters on front end listings have been updated with new UI/UX.
    - Users will now get unread message notifications in case they miss a message.
    - Flashcard module has been updated to notes which will let learners take notes on the platform.
