export default class AddTokenModal extends FormModal<import("flarum/common/components/FormModal").IFormModalAttrs, undefined> {
    constructor();
    oninit(vnode: any): void;
    fields: string[] | undefined;
    values: {} | undefined;
    title(): string | any[];
    content(): JSX.Element;
    onsubmit(e: any): void;
}
import FormModal from 'flarum/common/components/FormModal';
