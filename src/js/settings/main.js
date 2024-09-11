import ReactDOM from 'react-dom';
import 'antd/dist/antd.css';

import Settings from './Settings';

const toolbar = document.querySelector("#raw-settings");
ReactDOM.render(<Settings/>, toolbar);