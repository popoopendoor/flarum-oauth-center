export default class Scope extends Model {
    scope: () => any;
    resource_path: () => any;
    method: () => any;
    visible_fields: () => any;
    is_default: () => any;
    scope_name: () => any;
    scope_icon: () => any;
    scope_desc: () => any;
}
import Model from 'flarum/common/Model';
