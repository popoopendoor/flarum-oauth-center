export default class Token extends Model {
    access_token: () => any;
    client_id: () => any;
    user_id: () => any;
    expires: () => Date | null | undefined;
    scope: () => any;
}
import Model from 'flarum/common/Model';
