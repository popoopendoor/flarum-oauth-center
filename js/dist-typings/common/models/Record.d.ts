export default class Record extends Model {
    client: () => false | Model;
    user_id: () => any;
    authorized_at: () => Date | null | undefined;
}
import Model from 'flarum/common/Model';
