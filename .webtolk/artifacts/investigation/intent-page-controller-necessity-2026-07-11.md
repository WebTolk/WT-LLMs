# Intent And Page Controller Necessity

## Question

Can the administrator `IntentController`, `IntentsController`, `PageController`, and `PagesController` be removed because Joomla base controllers already implement form and batch CRUD?

## Joomla 6 Core Evidence

- `FormController` implements add/edit/apply/save/cancel behavior and infers `view_item` from the concrete controller context plus `view_list` by pluralization.
- The administrator dispatcher still resolves the task prefix to a concrete controller name. Tasks such as `intent.edit`, `intent.save`, `page.edit`, and `page.save` therefore require the corresponding named item controller.
- `AdminController` implements batch delete/publish/order actions, but its inherited default model lookup follows the concrete list-controller name.
- WT LLMs list tasks must mutate the item models `IntentModel` and `PageModel`, not `IntentsModel` and `PagesModel`. The two collection controllers therefore override `getModel()` to select the singular model.

## REST API Boundary

- Webservice routes map only to `com_wtllms/api/src/Controller/WtllmsController.php`.
- REST intent/page handlers load administrator models directly through `getAdministratorModel()`.
- REST CRUD does not call the four administrator controllers.
- Removing the administrator controllers would not directly remove REST routes, but it would break administrator task dispatch and batch model selection.

## Decision

- Keep all four controllers.
- `IntentController` and `PageController` are thin but required task targets for Joomla administrator form CRUD.
- `IntentsController` and `PagesController` are required for batch actions and their singular-model mapping.
- The explicit `view_item` and `view_list` values in the item controllers duplicate Joomla's current inference, but retaining them is harmless and makes the redirect contract explicit.
- No controller consolidation or deletion is justified in this change.
