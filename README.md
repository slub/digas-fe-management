# DiGA.Sax Frontend Management

## What it is

This extension provides the possibility to register for frontend user acconts on the DiGA.Sax website (frontend user management). Frontend users are ordinary TYPO3 frontend users and much of TYPO3 features are used.

Frontend users have the possibility to request access to access-restricted documents. The request will be confirmed or rejected by an administrative user. 

## Features

* different roles (frontend user groups) for the users
  * private, institutional, company users with individual access rights
  * users with global access right
  * administrative users
* administrator dashboard
  * list and edit all users
  * edit, confirm or reject user access requests
* basket feature to add multiple documents into one request
* access restriction on frontend level depending on frontend user groups and individual access rights
* statistics function for downloads and workviews for administrators and the user itself
* save individual search requests
* scheduler tasks for jobs for the user access management 

## Requirements

This extension needs the following requirements to work properly:

* PHP 8.2-8.4
* TYPO3 12.4 or 13.4
* [Kitodo.Presentation 7.1](https://github.com/kitodo/kitodo-presentation)
* Sitepackage [slub_web_digas](https://git.slub-dresden.de/slub-webseite/slub-web-digas)
* Extension [fe_change_pwd](https://github.com/derhansen/fe_change_pwd) 4.x or 5.x
* Extension [femanager](https://github.com/in2code-de/femanager) 8.x or 13.x

Integrations that need to react to frontend-user activation changes can subscribe to the PSR-14 event `Slub\DigasFeManagement\Event\BeforeUserStatusChangeEvent`.

## Contact

If you have any questions about this extension, you may reach the developer via typo3@slub-dresden.de.
