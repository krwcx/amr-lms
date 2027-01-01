(()=>{"use strict";var e={n:t=>{var a=t&&t.__esModule?()=>t.default:()=>t;return e.d(a,{a}),a},d:(t,a)=>{for(var l in a)e.o(a,l)&&!e.o(t,l)&&Object.defineProperty(t,l,{enumerable:!0,get:a[l]})},o:(e,t)=>Object.prototype.hasOwnProperty.call(e,t)};const t=window.wp.element,a=window.wp.i18n,l=window.wp.blocks,r=window.wp.blockEditor,s=window.wp.components,n=window.wp.serverSideRender;var o=e.n(n);const i="amrlms/al-login",d=(0,a.__)("Amr LMS Login","amrlms");(0,l.registerBlockType)(i,{title:d,description:(0,a.__)("This block adds the login button on any page","amrlms"),icon:"admin-network",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{login_url:{type:"string",default:""},login_label:{type:"string",default:""},login_placement:{type:"string",default:""},login_button:{type:"string",default:""},logout_url:{type:"string",default:""},logout_label:{type:"string",default:""},logout_placement:{type:"string",default:"right"},logout_button:{type:"string",default:""},preview_show:{type:"boolean",default:!0},preview_action:{type:"string",default:""},example_show:{type:"boolean",default:0}},edit:function(e){const{attributes:{login_url:l,login_label:n,login_placement:u,login_button:c,logout_url:p,logout_label:_,logout_placement:h,logout_button:g,preview_show:m,preview_action:b,example_show:f},setAttributes:y}=e,w=(0,r.useBlockProps)(),v=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Login Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.__)("Login URL","amrlms"),help:(0,a.__)("Override default login URL","amrlms"),value:l||"",onChange:e=>y({login_url:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Login Label","amrlms"),help:(0,a.__)('Override default label "Login"',"amrlms"),value:n||"",onChange:e=>y({login_label:e})}),(0,t.createElement)(s.SelectControl,{key:"login_placement",label:(0,a.__)("Login Icon Placement","amrlms"),value:u,options:[{label:(0,a.__)("Left - To left of label","amrlms"),value:""},{label:(0,a.__)("Right - To right of label","amrlms"),value:"right"},{label:(0,a.__)("None - No icon","amrlms"),value:"none"}],onChange:e=>y({login_placement:e})}),(0,t.createElement)(s.SelectControl,{key:"login_button",label:(0,a.__)("Login Displayed as","amrlms"),help:(0,a.__)("Display as Button or link","amrlms"),value:c,options:[{label:(0,a.__)("Button","amrlms"),value:""},{label:(0,a.__)("Link","amrlms"),value:"link"}],onChange:e=>y({login_button:e})})),C=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Logout Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.__)("Logout URL","amrlms"),help:(0,a.__)("Override default logout URL","amrlms"),value:p||"",onChange:e=>y({logout_url:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Logout Label","amrlms"),help:(0,a.__)('Override default label "Logout"',"amrlms"),value:_||"",onChange:e=>y({logout_label:e})}),(0,t.createElement)(s.SelectControl,{key:"logout_placement",label:(0,a.__)("Logout Icon Placement","amrlms"),value:h,options:[{label:(0,a.__)("Left - To left of label","amrlms"),value:"left"},{label:(0,a.__)("Right - To right of label","amrlms"),value:"right"},{label:(0,a.__)("None - No icon","amrlms"),value:"none"}],onChange:e=>y({logout_placement:e})}),(0,t.createElement)(s.SelectControl,{key:"logout_button",label:(0,a.__)("Logout Displayed as","amrlms"),help:(0,a.__)("Display as Button or link","amrlms"),value:g,options:[{label:(0,a.__)("Button","amrlms"),value:""},{label:(0,a.__)("Link","amrlms"),value:"link"}],onChange:e=>y({logout_button:e})})),E=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!m,onChange:e=>y({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.SelectControl,{key:"preview_action",label:(0,a.__)("Preview Action","amrlms"),value:b,options:[{label:(0,a.__)("Login","amrlms"),value:"login"},{label:(0,a.__)("Logout","amrlms"),value:"logout"}],onChange:e=>y({preview_action:e})})),x=(0,t.createElement)(r.InspectorControls,{key:"controls"},v,C,E);function k(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),d)}function T(e){return k()}return(0,t.createElement)("div",w,x,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(0,t.createElement)(o(),{block:i,attributes:a,key:i,EmptyResponsePlaceholder:T}):k();var a},[e.attributes])))},save:e=>{}});const u=window.amrlms||{};u.global=u.global||{},u.global.scrollOffset=u.global.scrollOffset||0,window.amrlms=window.amrlms||{},amrlms.customLabel=amrlms.customLabel||{},amrlms.customLabel={get:function(e=""){return void 0!==amrlms_settings.meta.post&&""!==e&&void 0!==amrlms_settings.settings.custom_labels[e]?amrlms_settings.settings.custom_labels[e]:e},getLower:function(e=""){return void 0!==amrlms_settings.meta.post&&""!==e&&void 0!==amrlms_settings.settings.custom_labels[e+"_lower"]?amrlms_settings.settings.custom_labels[e+"_lower"]:e},getSlug:function(e=""){return""!==e&&void 0!==amrlms_settings.settings.custom_labels[e+"_slug"]?amrlms_settings.settings.custom_labels[e+"_slug"]:e}},amrlms.scrollTo=function(e){const t=function(){const e=document.querySelector("#wpadminbar");return e&&e.offsetHeight||0}(),a=e.getBoundingClientRect().top+window.scrollY;window.scroll({top:a-t-parseInt(u.global.scrollOffset,10)})};const c=amrlms.customLabel.get;function p(e=""){return""!==e&&void 0!==amrlms_settings.meta.post[e]?amrlms_settings.meta.post[e]:void 0!==amrlms_settings.meta.post?amrlms_settings.meta.post:void 0}function _(e=""){if(""!==e){if(void 0!==amrlms_settings.settings.per_page[e])return amrlms_settings.settings.per_page[e]}else if(void 0!==amrlms_settings.meta.posts_per_page)return amrlms_settings.meta.posts_per_page}function h(e){if(void 0===e)return 0;const t=parseInt(e);return isNaN(t)?0:t}function g(){return void 0!==amrlms_settings.templates.active?amrlms_settings.templates.active:""}function m(){let e=function(){if("legacy"==g()){let e=function(){if(void 0!==amrlms_settings.templates.list){let e=g();if(void 0!==e&&""!==e&&void 0!==amrlms_settings.templates.list[e])return amrlms_settings.templates.list[e]}return""}();return sprintf(
// translators: placeholder: current template name.
// translators: placeholder: current template name.
(0,a._x)('The current Amr LMS template "%s" does not support this block. Please select a different template.',"placeholder: current template name","amrlms"),e)}return""}();return""!==e?(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Warning","amrlms"),opened:!0},(0,t.createElement)(s.TextControl,{help:e,value:"",type:"hidden",className:"notice notice-error"})):""}amrlms.customLabel.getLower,amrlms.customLabel.getSlug;const b="amrlms/al-profile",f=(0,a.__)("Amr LMS Profile","amrlms");(0,l.registerBlockType)(b,{title:f,description:(0,a.sprintf)(
// translators: placeholders: Courses, Course, Quiz.
// translators: placeholders: Courses, Course, Quiz.
(0,a._x)("Displays user's enrolled %1$s, %2$s progress, %3$s scores, and achieved certificates.","placeholders: Courses, Course, Quiz","amrlms"),c("courses"),c("course"),c("quiz")),icon:"id-alt",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{per_page:{type:"string",default:""},orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},course_points_user:{type:"boolean",default:1},expand_all:{type:"boolean",default:0},profile_link:{type:"boolean",default:1},show_header:{type:"boolean",default:1},show_search:{type:"boolean",default:1},show_quizzes:{type:"boolean",default:1},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},quiz_num:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{per_page:l,orderby:n,order:i,course_points_user:d,expand_all:u,profile_link:h,show_header:g,show_search:m,show_quizzes:y,preview_user_id:w,preview_show:v,quiz_num:C,example_show:E},setAttributes:x}=e,k=(0,r.useBlockProps)(),T=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("%s per page","placeholder: Courses","amrlms"),c("courses")),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: per_page","amrlms"),_("per_page")),value:l||"",type:"number",onChange:function(e){x(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholders: Quiz, Course.
// translators: placeholders: Quiz, Course.
(0,a._x)("%1$s attempts per %2$s","placeholders: Quiz, Course","amrlms"),c("quiz"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all attempts.","placeholder: per_page","amrlms"),_("per_page")),value:C||"",type:"number",onChange:function(e){x(""!=e&&e<0?{quiz_num:"0"}:{quiz_num:e})}}),(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:n,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>x({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:i,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>x({order:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Search","amrlms"),checked:!!m,onChange:e=>x({show_search:e}),help:(0,a.__)("AL30 template only","amrlms")}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Profile Header","amrlms"),checked:!!g,onChange:e=>x({show_header:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Show Earned %s Points","placeholder: Course","amrlms"),c("course")),checked:!!d,onChange:e=>x({course_points_user:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Profile Link","amrlms"),checked:!!h,onChange:e=>x({profile_link:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Show User %s Attempts","placeholder: Quiz","amrlms"),c("quiz")),checked:!!y,onChange:e=>x({show_quizzes:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Expand All %s Sections","placeholder: Course","amrlms"),c("course")),checked:!!u,onChange:e=>x({expand_all:e})})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!v,onChange:e=>x({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:w||"",type:"number",onChange:function(e){x(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function P(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),f)}function D(e){return P()}return(0,t.createElement)("div",k,T,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:b,attributes:a,key:b,EmptyResponsePlaceholder:D})):P();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const y="amrlms/al-course-list",w=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s List","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(y,{title:w,description:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("This block shows a list of %s.","placeholder: Courses","amrlms"),c("courses")),icon:"list-view",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},per_page:{type:"string",default:""},mycourses:{type:"string",default:""},status:{type:"array",default:["not_started","in_progress","completed"]},show_content:{type:"boolean",default:!0},show_thumbnail:{type:"boolean",default:!0},course_category_name:{type:"string",default:""},course_cat:{type:"string",default:""},course_categoryselector:{type:"boolean",default:!1},course_tag:{type:"string",default:""},course_tag_id:{type:"string",default:""},category_name:{type:"string",default:""},cat:{type:"string",default:""},categoryselector:{type:"boolean",default:!1},tag:{type:"string",default:""},tag_id:{type:"string",default:""},course_grid:{type:"boolean"},progress_bar:{type:"boolean",default:!1},col:{type:"integer",default:amrlms_settings.plugins["amrlms-course-grid"].col_default||3},price_type:{type:"array",default:["open","closed"]},preview_show:{type:"boolean",default:!0},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{orderby:l,order:n,per_page:i,mycourses:d,status:u,show_content:h,show_thumbnail:g,course_category_name:m,course_cat:b,course_categoryselector:f,course_tag:v,course_tag_id:C,category_name:E,cat:x,categoryselector:k,tag:T,tag_id:P,course_grid:D,progress_bar:I,col:S,preview_user_id:z,preview_show:B,example_show:q,price_type:L},setAttributes:O}=e,U=(0,r.useBlockProps)();let N="",A="",$="",G=!0;if(!0===amrlms_settings.plugins["amrlms-course-grid"].enabled){void 0===D||1!=D&&0!=D||(G=D);let e=!1;1==G&&(e=!0),$=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Grid Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Grid","amrlms"),checked:!!G,onChange:e=>O({course_grid:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Progress Bar","amrlms"),checked:!!I,onChange:e=>O({progress_bar:e})}),(0,t.createElement)(s.RangeControl,{label:(0,a.__)("Columns","amrlms"),value:S||amrlms_settings.plugins["amrlms-course-grid"].col_default,min:1,max:amrlms_settings.plugins["amrlms-course-grid"].col_max,step:1,onChange:e=>O({col:e})}))}N=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Content","amrlms"),checked:!!h,onChange:e=>O({show_content:e})}),A=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!g,onChange:e=>O({show_thumbnail:e})});const R=(0,t.createElement)(s.PanelBody,{className:"amrlms-block-controls-panel amrlms-block-controls-panel-al-course-list",title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:l,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>O({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:n,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>O({order:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("%s per page","placeholder: Courses","amrlms"),c("courses")),help:(0,a.sprintf)(
// translators: placeholder: default per page.
// translators: placeholder: default per page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: default per page","amrlms"),_("per_page")),value:i||"",type:"number",onChange:function(e){O(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),(0,t.createElement)(s.SelectControl,{multiple:!0,key:"price_type",label:(0,a.sprintf)(
// translators: placeholder: Course Access Mode(s).
// translators: placeholder: Course Access Mode(s).
(0,a._x)("%s Access Mode(s)","placeholder: Course Access Mode(s)","amrlms"),c("course")),help:(0,a.__)("Ctrl+click to deselect selected items.","amrlms"),value:L,options:[{label:(0,a.__)("Open","amrlms"),value:"open"},{label:(0,a.__)("Closed","amrlms"),value:"closed"}],onChange:e=>O({price_type:e})}),(0,t.createElement)(s.SelectControl,{key:"mycourses",label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("My %s","placeholder: Courses","amrlms"),c("courses")),value:d,options:[{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Show All %s (default)","placeholder: Courses","amrlms"),c("courses")),value:""},{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Show Enrolled %s only","placeholder: Courses","amrlms"),c("courses")),value:"enrolled"},{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Show not-Enrolled %s only","placeholder: Courses","amrlms"),c("courses")),value:"not-enrolled"}],onChange:e=>O({mycourses:e})}),"enrolled"===d&&(0,t.createElement)(s.SelectControl,{multiple:!0,key:"status",label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Enrolled %s Status","placeholder: Courses","amrlms"),c("courses")),help:(0,a.__)("Ctrl+click to deselect selected items.","amrlms"),value:u,options:[{label:(0,a.__)("Not Started","amrlms"),value:"not_started"},{label:(0,a.__)("In Progress","amrlms"),value:"in_progress"},{label:(0,a.__)("Completed","amrlms"),value:"completed"}],onChange:e=>O({status:e})}),N,A);let Q="";if("yes"===amrlms_settings.settings.courses_taxonomies.al_course_category){let e=!1;""==m&&""==b||(e=!0),Q=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Category Settings","placeholder: Course","amrlms"),c("course")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Category Slug","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned category slug.","placeholder: Courses","amrlms"),c("courses")),value:m||"",onChange:e=>O({course_category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Category ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Courses","amrlms"),c("courses")),value:b||"",type:"number",onChange:function(e){O(""!=e&&e<0?{course_cat:"0"}:{course_cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Category Selector","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows a %s category dropdown.","placeholder: Courses","amrlms"),c("courses")),checked:!!f,onChange:e=>O({course_categoryselector:e})}))}let M="";if("yes"===amrlms_settings.settings.courses_taxonomies.al_course_tag){let e=!1;""==v&&""==C||(e=!0),M=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Tag Settings","placeholder: Course","amrlms"),c("course")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Tag Slug","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned tag slug.","placeholder: Courses","amrlms"),c("courses")),value:v||"",onChange:e=>O({course_tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Tag ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned tag ID.","placeholder: Courses","amrlms"),c("courses")),value:C||"",type:"number",onChange:function(e){O(""!=e&&e<0?{course_tag_id:"0"}:{course_tag_id:e})}}))}let V="";if("yes"===amrlms_settings.settings.courses_taxonomies.wp_post_category){let e=!1;""==E&&""==x||(e=!0),V=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Category Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Category Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned WP Category slug.","placeholder: Courses","amrlms"),c("courses")),value:E||"",onChange:e=>O({category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Category ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Courses","amrlms"),c("courses")),value:x||"",type:"number",onChange:function(e){O(""!=e&&e<0?{cat:"0"}:{cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("WP Category Selector","amrlms"),help:(0,a.__)("shows a WP category dropdown.","amrlms"),checked:!!k,onChange:e=>O({categoryselector:e})}))}let W="";if("yes"===amrlms_settings.settings.courses_taxonomies.wp_post_tag){let e=!1;""==T&&""==P||(e=!0),W=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Tag Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned WP tag slug.","placeholder: Courses","amrlms"),c("courses")),value:T||"",onChange:e=>O({tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("shows %s with mentioned WP tag ID.","placeholder: Courses","amrlms"),c("courses")),value:P||"",type:"number",onChange:function(e){O(""!=e&&e<0?{tag_id:"0"}:{tag_id:e})}}))}const j=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!B,onChange:e=>O({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:z||"",type:"number",onChange:function(e){O(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),F=(0,t.createElement)(r.InspectorControls,{key:"controls"},R,$,Q,M,V,W,j);function H(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),w)}function Y(e){return H()}return(0,t.createElement)("div",U,F,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:y,attributes:a,key:y,EmptyResponsePlaceholder:Y})):H();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const v="amrlms/al-lesson-list",C=(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("Amr LMS %s List","placeholder: Lesson","amrlms"),c("lesson"));(0,l.registerBlockType)(v,{title:C,description:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("This block shows a list of %s.","placeholder: Lessons","amrlms"),c("lessons")),icon:"list-view",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},per_page:{type:"string",default:""},course_id:{type:"string",default:""},show_content:{type:"boolean",default:!0},show_thumbnail:{type:"boolean",default:!0},lesson_category_name:{type:"string",default:""},lesson_cat:{type:"string",default:""},lesson_categoryselector:{type:"boolean",default:!1},lesson_tag:{type:"string",default:""},lesson_tag_id:{type:"string",default:""},category_name:{type:"string",default:""},cat:{type:"string",default:""},categoryselector:{type:"boolean",default:!1},tag:{type:"string",default:""},tag_id:{type:"string",default:""},course_grid:{type:"boolean"},col:{type:"integer",default:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default||3},preview_show:{type:"boolean",default:!0},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{orderby:l,order:n,per_page:i,course_id:d,show_content:u,show_thumbnail:h,lesson_category_name:g,lesson_cat:m,lesson_categoryselector:b,lesson_tag:f,lesson_tag_id:y,category_name:w,cat:E,categoryselector:x,tag:k,tag_id:T,course_grid:P,col:D,preview_show:I,preview_user_id:S,example_show:z},setAttributes:B}=e,q=(0,r.useBlockProps)();let L="",O="",U="",N=!0;if(!0===amrlms_settings.plugins["amrlms-course-grid"].enabled){void 0===P||1!=P&&0!=P||(N=P);let e=!1;1==N&&(e=!0),U=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Grid Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Grid","amrlms"),checked:!!N,onChange:e=>B({course_grid:e})}),(0,t.createElement)(s.RangeControl,{label:(0,a.__)("Columns","amrlms"),value:D||amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default,min:1,max:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_max,step:1,onChange:e=>B({col:e})}))}L=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Content","amrlms"),checked:!!u,onChange:e=>B({show_content:e})}),O=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!h,onChange:e=>B({show_thumbnail:e})});const A=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID to limit listing. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:d||"",type:"number",onChange:function(e){B(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:l,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>B({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:n,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>B({order:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("%s per page","placeholder: Lessons","amrlms"),c("lessons")),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: per_page","amrlms"),_("per_page")),value:i||"",type:"number",onChange:function(e){B(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),L,O);let $="";if("yes"===amrlms_settings.settings.lessons_taxonomies.al_lesson_category){let e=!1;""==g&&""==m||(e=!0),$=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Category Settings","placeholder: Lesson","amrlms"),c("lesson")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Category Slug","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned category slug.","placeholder: Lessons","amrlms"),c("lessons")),value:g||"",onChange:e=>B({lesson_category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Category ID","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Lessons","amrlms"),c("lessons")),value:m||"",type:"number",onChange:function(e){B(""!=e&&e<0?{lesson_cat:"0"}:{lesson_cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Category Selector","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows a %s category dropdown.","placeholder: Lessons","amrlms"),c("lessons")),checked:!!b,onChange:e=>B({lesson_categoryselector:e})}))}let G="";if("yes"===amrlms_settings.settings.lessons_taxonomies.al_lesson_tag){let e=!1;""==f&&""==y||(e=!0),G=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Tag Settings","placeholder: Lesson","amrlms"),c("lesson")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Tag Slug","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned tag slug.","placeholder: Lessons","amrlms"),c("lessons")),value:f||"",onChange:e=>B({lesson_tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Tag ID","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned tag ID.","placeholder: Lessons","amrlms"),c("lessons")),value:y||"",type:"number",onChange:function(e){B(""!=e&&e<0?{lesson_tag_id:"0"}:{lesson_tag_id:e})}}))}let R="";if("yes"===amrlms_settings.settings.lessons_taxonomies.wp_post_category){let e=!1;""==w&&""==E||(e=!0),R=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Category Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Category Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned WP Category slug.","placeholder: Lessons","amrlms"),c("lessons")),value:w||"",onChange:e=>B({category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s Category ID","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Lessons","amrlms"),c("lessons")),value:E||"",type:"number",onChange:function(e){B(""!=e&&e<0?{cat:"0"}:{cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("WP Category Selector","amrlms"),help:(0,a.__)("shows a WP category dropdown.","amrlms"),checked:!!x,onChange:e=>B({categoryselector:e})}))}let Q="";if("yes"===amrlms_settings.settings.lessons_taxonomies.wp_post_tag){let e=!1;""==k&&""==T||(e=!0),Q=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Tag Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned WP tag slug.","placeholder: Lessons","amrlms"),c("lessons")),value:k||"",onChange:e=>B({tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Lessons.
// translators: placeholder: Lessons.
(0,a._x)("shows %s with mentioned WP tag ID.","placeholder: Lessons","amrlms"),c("lessons")),value:T||"",type:"number",onChange:function(e){B(""!=e&&e<0?{tag_id:"0"}:{tag_id:e})}}))}const M=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!I,onChange:e=>B({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:S||"",type:"number",onChange:function(e){B(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),V=(0,t.createElement)(r.InspectorControls,{key:"controls"},A,U,$,G,R,Q,M);function W(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),C)}function j(e){return W()}return(0,t.createElement)("div",q,V,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:v,attributes:a,key:v,EmptyResponsePlaceholder:j})):W();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const E="amrlms/al-topic-list",x=(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("Amr LMS %s List","placeholder: Topic","amrlms"),c("topic"));(0,l.registerBlockType)(E,{title:x,description:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("This block shows a list of %s.","placeholder: Topics","amrlms"),c("topics")),icon:"list-view",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},per_page:{type:"string",default:""},course_id:{type:"string",default:""},lesson_id:{type:"string",default:""},show_content:{type:"boolean",default:!0},show_thumbnail:{type:"boolean",default:!0},topic_category_name:{type:"string",default:""},topic_cat:{type:"string",default:""},topic_categoryselector:{type:"boolean",default:!1},topic_tag:{type:"string",default:""},topic_tag_id:{type:"string",default:""},category_name:{type:"string",default:""},cat:{type:"string",default:""},categoryselector:{type:"boolean",default:!1},tag:{type:"string",default:""},tag_id:{type:"string",default:""},course_grid:{type:"boolean"},col:{type:"integer",default:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default||3},example_show:{type:"boolean",default:0},preview_show:{type:"boolean",default:!0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{orderby:l,order:n,per_page:i,course_id:d,lesson_id:u,show_content:h,show_thumbnail:g,topic_category_name:m,topic_cat:b,topic_categoryselector:f,topic_tag:y,topic_tag_id:w,category_name:v,cat:C,categoryselector:k,tag:T,tag_id:P,course_grid:D,col:I,preview_show:S,example_show:z},setAttributes:B}=e,q=(0,r.useBlockProps)();let L="",O="",U="",N=!0;if(!0===amrlms_settings.plugins["amrlms-course-grid"].enabled){void 0===D||1!=D&&0!=D||(N=D);let e=!1;1==N&&(e=!0),U=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Grid Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Grid","amrlms"),checked:!!N,onChange:e=>B({course_grid:e})}),(0,t.createElement)(s.RangeControl,{label:(0,a.__)("Columns","amrlms"),value:I||amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default,min:1,max:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_max,step:1,onChange:e=>B({col:e})}))}L=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Content","amrlms"),checked:!!h,onChange:e=>B({show_content:e})}),O=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!g,onChange:e=>B({show_thumbnail:e})});const A=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID to limit listing. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:d||"",type:"number",onChange:function(e){B(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s ID","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholders: Lesson, Course.
// translators: placeholders: Lesson, Course.
(0,a._x)("Enter single %1$s ID to limit listing. Leave blank if used within a %2$s.","placeholders: Lesson, Course","amrlms"),c("lesson"),c("course")),value:u||"",type:"number",onChange:function(e){B(""!=e&&e<0?{lesson_id:"0"}:{lesson_id:e})}}),(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:l,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>B({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:n,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>B({order:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("%s per page","placeholder: Topics","amrlms"),c("topics")),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: per_page","amrlms"),_("per_page")),value:i||"",type:"number",onChange:function(e){B(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),L,O);let $="";if("yes"===amrlms_settings.settings.topics_taxonomies.al_topic_category){let e=!1;""==m&&""==b||(e=!0),$=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Category Settings","placeholder: Topic","amrlms"),c("topic")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Category Slug","placeholder: Topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned category slug.","placeholder: Topics","amrlms"),c("topics")),value:m||"",onChange:e=>B({topic_category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Category ID","placeholder: Topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Topics","amrlms"),c("topics")),value:b||"",type:"number",onChange:function(e){B(""!=e&&e<0?{topic_cat:"0"}:{topic_cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: topic.
// translators: placeholder: topic.
(0,a._x)("%s Category Selector","placeholder: topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows a %s category dropdown.","placeholder: Topics","amrlms"),c("topics")),checked:!!f,onChange:e=>B({topic_categoryselector:e})}))}let G="";if("yes"===amrlms_settings.settings.topics_taxonomies.al_topic_tag){let e=!1;""==y&&""==w||(e=!0),G=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Tag Settings","placeholder: Topic","amrlms"),c("topic")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Tag Slug","placeholder: Topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned tag slug.","placeholder: Topics","amrlms"),c("topics")),value:y||"",onChange:e=>B({topic_tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Tag ID","placeholder: Topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned tag ID.","placeholder: Topics","amrlms"),c("topics")),value:w||"",type:"number",onChange:function(e){B(""!=e&&e<0?{topic_tag_id:"0"}:{topic_tag_id:e})}}))}let R="";if("yes"===amrlms_settings.settings.topics_taxonomies.wp_post_category){let e=!1;""==v&&""==C||(e=!0),R=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Category Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Category Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned WP Category slug.","placeholder: Topics","amrlms"),c("topics")),value:v||"",onChange:e=>B({category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Topic.
// translators: placeholder: Topic.
(0,a._x)("%s Category ID","placeholder: Topic","amrlms"),c("topic")),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Topics","amrlms"),c("topics")),value:C||"",type:"number",onChange:function(e){B(""!=e&&e<0?{cat:"0"}:{cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("WP Category Selector","amrlms"),help:(0,a.__)("shows a WP category dropdown.","amrlms"),checked:!!k,onChange:e=>B({categoryselector:e})}))}let Q="";if("yes"===amrlms_settings.settings.topics_taxonomies.wp_post_tag){let e=!1;""==T&&""==P||(e=!0),Q=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Tag Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned WP tag slug.","placeholder: Topics","amrlms"),c("topics")),value:T||"",onChange:e=>B({tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Topics.
// translators: placeholder: Topics.
(0,a._x)("shows %s with mentioned WP tag ID.","placeholder: Topics","amrlms"),c("topics")),value:P||"",type:"number",onChange:function(e){B(""!=e&&e<0?{tag_id:"0"}:{tag_id:e})}}))}const M=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!S,onChange:e=>B({preview_show:e})})),V=(0,t.createElement)(r.InspectorControls,{key:"controls"},A,U,$,G,R,Q,M);function W(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),x)}function j(e){return W()}return(0,t.createElement)("div",q,V,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:E,attributes:a,key:E,EmptyResponsePlaceholder:j})):W();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const k="amrlms/al-quiz-list",T=(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Amr LMS %s List","placeholder: Quiz","amrlms"),c("quiz"));(0,l.registerBlockType)(k,{title:T,description:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("This block shows a list of %s.","placeholder: Quizzes","amrlms"),c("quizzes")),icon:"list-view",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},per_page:{type:"string",default:""},course_id:{type:"string",default:""},lesson_id:{type:"string",default:""},show_content:{type:"boolean",default:!0},show_thumbnail:{type:"boolean",default:!0},quiz_category_name:{type:"string",default:""},quiz_cat:{type:"string",default:""},quiz_categoryselector:{type:"boolean",default:!1},quiz_tag:{type:"string",default:""},quiz_tag_id:{type:"string",default:""},category_name:{type:"string",default:""},cat:{type:"string",default:""},categoryselector:{type:"boolean",default:!1},tag:{type:"string",default:""},tag_id:{type:"string",default:""},course_grid:{type:"boolean"},col:{type:"integer",default:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default||3},preview_show:{type:"boolean",default:!0},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{orderby:l,order:n,per_page:i,course_id:d,lesson_id:u,show_content:h,show_thumbnail:g,quiz_category_name:m,quiz_cat:b,quiz_categoryselector:f,quiz_tag:y,quiz_tag_id:w,category_name:v,cat:C,categoryselector:E,tag:x,tag_id:P,course_grid:D,col:I,preview_show:S,example_show:z},setAttributes:B}=e,q=(0,r.useBlockProps)();let L="",O="",U="",N=!0;if(!0===amrlms_settings.plugins["amrlms-course-grid"].enabled){void 0===D||1!=D&&0!=D||(N=D);let e=!1;1==N&&(e=!0),U=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Grid Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Grid","amrlms"),checked:!!N,onChange:e=>B({course_grid:e})}),(0,t.createElement)(s.RangeControl,{label:(0,a.__)("Columns","amrlms"),value:I||amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default,min:1,max:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_max,step:1,onChange:e=>B({col:e})}))}L=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Content","amrlms"),checked:!!h,onChange:e=>B({show_content:e})}),O=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!g,onChange:e=>B({show_thumbnail:e})});const A=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID to limit listing. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:d||"",type:"number",onChange:function(e){B(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Lesson.
// translators: placeholder: Lesson.
(0,a._x)("%s ID","placeholder: Lesson","amrlms"),c("lesson")),help:(0,a.sprintf)(
// translators: placeholders: Lesson, Course.
// translators: placeholders: Lesson, Course.
(0,a._x)("Enter single %1$s ID to limit listing. Leave blank if used within a %2$s. Zero for global.","placeholders: Lesson, Course","amrlms"),c("lesson"),c("course")),value:u||"",type:"number",onChange:function(e){B(""!=e&&e<0?{lesson_id:"0"}:{lesson_id:e})}}),(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:l,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>B({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:n,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>B({order:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("%s per page","placeholder: Quizzes","amrlms"),c("quizzes")),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: per_page","amrlms"),_("per_page")),value:i||"",type:"number",onChange:function(e){B(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),L,O);let $="";if("yes"===amrlms_settings.settings.quizzes_taxonomies.al_quiz_category){let e=!1;""==m&&""==b||(e=!0),$=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Category Settings","placeholder: Quiz","amrlms"),c("quiz")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Category Slug","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned category slug.","placeholder: Quizzes","amrlms"),c("quizzes")),value:m||"",onChange:e=>B({quiz_category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Category ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Quizzes","amrlms"),c("quizzes")),value:b||"",type:"number",onChange:function(e){B(""!=e&&e<0?{quiz_cat:"0"}:{quiz_cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Category Selector","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows a %s category dropdown.","placeholder: Quizzes","amrlms"),c("quizzes")),checked:!!f,onChange:e=>B({quiz_categoryselector:e})}))}let G="";if("yes"===amrlms_settings.settings.quizzes_taxonomies.al_quiz_tag){let e=!1;""==y&&""==w||(e=!0),G=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Tag Settings","placeholder: Quiz","amrlms"),c("quiz")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Tag Slug","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned tag slug.","placeholder: Quizzes","amrlms"),c("quizzes")),value:y||"",onChange:e=>B({quiz_tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Tag ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned tag ID.","placeholder: Quizzes","amrlms"),c("quizzes")),value:w||"",type:"number",onChange:function(e){B(""!=e&&e<0?{quiz_tag_id:"0"}:{quiz_tag_id:e})}}))}let R="";if("yes"===amrlms_settings.settings.quizzes_taxonomies.wp_post_category){let e=!1;""==v&&""==C||(e=!0),R=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Category Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Category Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned WP Category slug.","placeholder: Quizzes","amrlms"),c("quizzes")),value:v||"",onChange:e=>B({category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Category ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Quizzes","amrlms"),c("quizzes")),value:C||"",type:"number",onChange:function(e){B(""!=e&&e<0?{cat:"0"}:{cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("WP Category Selector","amrlms"),help:(0,a.__)("shows a WP category dropdown.","amrlms"),checked:!!E,onChange:e=>B({categoryselector:e})}))}let Q="";if("yes"===amrlms_settings.settings.quizzes_taxonomies.wp_post_tag){let e=!1;""==x&&""==P||(e=!0),Q=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Tag Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned WP tag slug.","placeholder: Quizzes","amrlms"),c("quizzes")),value:x||"",onChange:e=>B({tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("shows %s with mentioned WP tag ID.","placeholder: Quizzes","amrlms"),c("quizzes")),value:P||"",type:"number",onChange:function(e){B(""!=e&&e<0?{tag_id:"0"}:{tag_id:e})}}))}const M=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!S,onChange:e=>B({preview_show:e})})),V=(0,t.createElement)(r.InspectorControls,{key:"controls"},A,U,$,G,R,Q,M);function W(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),T)}function j(e){return W()}return(0,t.createElement)("div",q,V,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:k,attributes:a,key:k,EmptyResponsePlaceholder:j})):W();var a},[e.attributes])))},save:e=>{}});const P=wp.element.createElement,D=P("svg",{width:300,height:300,viewBox:"0 0 50 10"},P("path",{d:"M47.1,0h-44c-1.7,0-3,1.3-3,3v4c0,1.7,1.3,3,3,3h44c1.7,0,3-1.3,3-3V3C50.1,1.3,48.7,0,47.1,0z M48.1,7c0,0.6-0.4,1-1,1h-12 V2h12c0.6,0,1,0.4,1,1V7z"})),I="amrlms/al-course-progress",S=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Progress","placeholders: Course","amrlms"),c("course"));(0,l.registerBlockType)(I,{title:S,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays users progress bar for the %s.","placeholders: Course","amrlms"),c("course")),icon:D,category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string"},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:e=>{let{attributes:{course_id:l}}=e;const{attributes:{user_id:n,preview_show:i,preview_user_id:d,example_show:u},setAttributes:_}=e,h=(0,r.useBlockProps)(),g=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){_(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){_(""!=e&&e<0?{user_id:"0"}:{user_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!i,onChange:e=>_({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:d||"",type:"number",onChange:function(e){_(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function m(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),S)}function b(e){return m()}return(0,t.createElement)("div",h,g,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:I,attributes:a,key:I,EmptyResponsePlaceholder:b})):m();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const z=(0,a.__)("Amr LMS Visitor","amrlms");(0,l.registerBlockType)("amrlms/al-visitor",{title:z,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the content if the user is not enrolled into the %s.","placeholder: Course","amrlms"),c("course")),icon:"visibility",supports:{customClassName:!1},category:"amrlms-blocks",apiVersion:3,attributes:{display_type:{type:"string",default:""},course_id:{type:"string",default:""},group_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{display_type:l,course_id:n,group_id:o,user_id:i,autop:d},setAttributes:u}=e,_=(0,r.useBlockProps)();var g,m;g=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"}],help:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Leave blank to show the default %1$s or %2$s content table.","placeholders: Course, Group","amrlms"),c("course"),c("group")),onChange:e=>u({display_type:e})}),"amrlms-courses"===l?(u({group_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:n||"",type:"number",onChange:function(e){u(""!=e&&e<0?{course_id:"0"}:{course_id:e})}})):"groups"===l&&(u({course_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:o||"",type:"number",onChange:function(e){u(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}));const b=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},g,m,(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:i||"",type:"number",onChange:function(e){u(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!d,onChange:e=>u({autop:e})})));let f=l;if(""===f){let e=p();void 0!==e.post_type&&("amrlms-courses"===e.post_type?f="amrlms-courses":"groups"===e.post_type&&(f="groups"))}let y="";if("amrlms-courses"===f){let e=h(n);0===e&&(e=p("course_id"),e=h(e),0==e&&(y=(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course"))))}else if("groups"===f){let e=h(o);0===e&&(e=p("post_id"),e=h(e),0==e&&(y=(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group"))))}return y.length&&(y=(0,t.createElement)("span",{className:"amrlms-block-error-message"},y)),(0,t.createElement)("div",_,b,(0,t.createElement)("span",{className:"amrlms-inner-header"},z),(0,t.createElement)("div",{className:"amrlms-block-inner"},y,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const B=(0,a.__)("Amr LMS Student","amrlms");(0,l.registerBlockType)("amrlms/al-student",{title:B,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the content if the user is enrolled in the %s.","placeholders: Course","amrlms"),c("course")),icon:"welcome-learn-more",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{display_type:{type:"string",default:""},course_id:{type:"string",default:""},group_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{display_type:l,course_id:n,group_id:o,user_id:i,autop:d},setAttributes:u}=e,_=(0,r.useBlockProps)();var g,m;g=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"}],help:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Leave blank to show the default %1$s or %2$s content table.","placeholders: Course, Group","amrlms"),c("course"),c("group")),onChange:e=>u({display_type:e})}),"amrlms-courses"===l?(u({group_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:n||"",type:"number",onChange:function(e){u(""!=e&&e<0?{course_id:"0"}:{course_id:e})}})):"groups"===l&&(u({course_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:o||"",type:"number",onChange:function(e){u(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}));const b=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},g,m,(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:i||"",type:"number",onChange:function(e){u(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!d,onChange:e=>u({autop:e})})));let f=l;if(""===f){let e=p();void 0!==e.post_type&&("amrlms-courses"===e.post_type?f="amrlms-courses":"groups"===e.post_type&&(f="groups"))}let y="";if("amrlms-courses"===f){let e=h(n);0===e&&(e=p("course_id"),e=h(e),0==e&&(y=(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course"))))}else if("groups"===f){let e=h(o);0===e&&(e=p("post_id"),e=h(e),0==e&&(y=(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group"))))}return y.length&&(y=(0,t.createElement)("span",{className:"amrlms-block-error-message"},y)),(0,t.createElement)("div",_,b,(0,t.createElement)("span",{className:"amrlms-inner-header"},B),(0,t.createElement)("div",{className:"amrlms-block-inner"},y,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const q=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Complete","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)("amrlms/al-course-complete",{title:q,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the content if the user is enrolled into the %s and it is completed.","placeholders: Course","amrlms"),c("course")),icon:"star-filled",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{course_id:l,user_id:n,autop:o},setAttributes:i}=e,d=(0,r.useBlockProps)(),u=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){i(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){i(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!o,onChange:e=>i({autop:e})})));let _="",g=h(l);return 0===g&&(g=h(p("course_id"))),0==g&&(_=(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course"))),_.length&&(_=(0,t.createElement)("span",{className:"amrlms-block-error-message"},_)),(0,t.createElement)("div",d,u,(0,t.createElement)("span",{className:"amrlms-inner-header"},q),(0,t.createElement)("div",{className:"amrlms-block-inner"},_,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const L=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s In Progress","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)("amrlms/al-course-inprogress",{title:L,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the content if the user is enrolled into the %s but not yet completed.","placeholder: Course","amrlms"),c("course")),icon:"star-half",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{course_id:l,user_id:n,autop:o},setAttributes:i}=e,d=(0,r.useBlockProps)(),u=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){i(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){i(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!o,onChange:e=>i({autop:e})})));let _="",g=h(l);return 0===g&&(g=p("course_id"),g=h(g),0==g&&(_=(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")))),_.length&&(_=(0,t.createElement)("span",{className:"amrlms-block-error-message"},_)),(0,t.createElement)("div",d,u,(0,t.createElement)("span",{className:"amrlms-inner-header"},L),(0,t.createElement)("div",{className:"amrlms-block-inner"},_,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const O=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Not Started","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)("amrlms/al-course-notstarted",{title:O,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the content if the user is enrolled into the %s but not yet started.","placeholder: Course","amrlms"),c("course")),icon:"star-empty",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{course_id:l,user_id:n,autop:o},setAttributes:i}=e,d=(0,r.useBlockProps)(),u=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){i(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){i(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!o,onChange:e=>i({autop:e})})));let _="",g=h(l);return 0===g&&(g=p("course_id"),g=h(g),0==g&&(_=(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")))),_.length&&(_=(0,t.createElement)("span",{className:"amrlms-block-error-message"},_)),(0,t.createElement)("div",d,u,(0,t.createElement)("span",{className:"amrlms-inner-header"},O),(0,t.createElement)("div",{className:"amrlms-block-inner"},_,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const U="amrlms/al-course-resume",N=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Resume","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(U,{title:N,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Return to %s link/button.","placeholder: Course","amrlms"),c("course")),icon:"welcome-learn-more",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,example:{attributes:{example_show:1}},attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},label:{type:"string",default:""},html_class:{type:"string",default:""},button:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{course_id:l,user_id:n,label:i,html_class:d,button:u,preview_show:_,preview_user_id:h,example_show:g},setAttributes:m}=e,b=(0,r.useBlockProps)(),f=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){m(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){m(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.SelectControl,{key:"button",label:(0,a.__)("Show as button","amrlms"),value:u,options:[{label:(0,a.__)("Yes","amrlms"),value:"true"},{label:(0,a.__)("No","amrlms"),value:"false"}],onChange:e=>m({button:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Label","amrlms"),help:(0,a.__)("Label for link shown to user","amrlms"),value:i||"",onChange:e=>m({label:e})}),(0,t.createElement)(s.TextControl,{key:"html_class",label:(0,a.__)("Class","amrlms"),help:(0,a.__)("HTML class for link element","amrlms"),value:d||"",onChange:e=>m({html_class:e})})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!_,onChange:e=>m({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:h||"",type:"number",onChange:function(e){m(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function y(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),N)}function w(e){return y()}return(0,t.createElement)("div",b,f,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:U,attributes:a,key:U,EmptyResponsePlaceholder:w})):y();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const A="amrlms/al-course-info",$=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Info [al_course_info]","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(A,{title:$,description:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("This block shows the %s and progress for the user.","placeholder: Courses","amrlms"),c("course")),icon:"analytics",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{user_id:{type:"string",default:0},registered_show:{type:"boolean"},registered_show_thumbnail:{type:"boolean",default:!0},registered_num:{type:"string",default:""},registered_orderby:{type:"string",default:"title"},registered_order:{type:"string",default:"ASC"},progress_show:{type:"boolean"},progress_num:{type:"string",default:""},progress_orderby:{type:"string",default:"title"},progress_order:{type:"string",default:"ASC"},quiz_show:{type:"boolean"},quiz_num:{type:"string",default:""},quiz_orderby:{type:"string",default:"taken"},quiz_order:{type:"string",default:"DESC"},preview_show:{type:"boolean",default:!0},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{user_id:l,registered_show:n,registered_show_thumbnail:i,registered_num:d,registered_orderby:u,registered_order:h,progress_show:g,progress_num:m,progress_orderby:b,progress_order:f,quiz_show:y,quiz_num:w,quiz_orderby:v,quiz_order:C,preview_user_id:E,preview_show:x},setAttributes:k}=e,T=(0,r.useBlockProps)();void 0===n&&k({registered_show:!0}),void 0===g&&k({progress_show:!0}),void 0===y&&k({quiz_show:!0}),!1===n&&!1===g&&!1===y&&(k({registered_show:!0}),k({progress_show:!0}),k({quiz_show:!0}));const P=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:l||"",type:"number",onChange:function(e){k(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Show Registered %s","placeholder: Courses","amrlms"),c("courses")),checked:!!n,onChange:e=>k({registered_show:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Show %s Progress","placeholder: Course","amrlms"),c("course")),checked:!!g,onChange:e=>k({progress_show:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Show %s Attempts","placeholder: Quiz","amrlms"),c("quiz")),checked:!!y,onChange:e=>k({quiz_show:e})}));var D="";!0===n&&(D=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Courses.
// translators: placeholder: Courses.
(0,a._x)("Registered %s","placeholder: Courses","amrlms"),c("courses")),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!i,onChange:e=>k({registered_show_thumbnail:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("per page","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: per_page.
// translators: placeholder: per_page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: per_page","amrlms"),_("per_page")),value:d||"",min:0,max:100,type:"number",onChange:function(e){k(""!=e&&e<0?{registered_num:"0"}:{registered_num:e})}}),(0,t.createElement)(s.SelectControl,{key:"registered_orderby",label:(0,a.__)("Order by","amrlms"),value:u,options:[{label:(0,a.__)("Title - Order by post title (default)","amrlms"),value:"title"},{label:(0,a.__)("ID - Order by post id","amrlms"),value:"ID"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>k({registered_orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"registered_order",label:(0,a.__)("Order","amrlms"),value:h,options:[{label:(0,a.__)("ASC - lowest to highest values (default)","amrlms"),value:"ASC"},{label:(0,a.__)("DESC - highest to lowest values","amrlms"),value:"DESC"}],onChange:e=>k({registered_order:e})})));var I="";!0===g&&(I=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Progress","placeholder: Course","amrlms"),c("course")),initialOpen:!1},(0,t.createElement)(s.TextControl,{label:(0,a.__)("per page","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: progress_num.
// translators: placeholder: progress_num.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: progress_num","amrlms"),_("progress_num")),value:m||"",min:0,max:100,type:"number",onChange:function(e){k(""!=e&&e<0?{progress_num:"0"}:{progress_num:e})}}),(0,t.createElement)(s.SelectControl,{key:"progress_orderby",label:(0,a.__)("Order by","amrlms"),value:b,options:[{label:(0,a.__)("Title - Order by post title (default)","amrlms"),value:"title"},{label:(0,a.__)("ID - Order by post id","amrlms"),value:"ID"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>k({progress_orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"progress_order",label:(0,a.__)("Order","amrlms"),value:f,options:[{label:(0,a.__)("ASC - lowest to highest values (default)","amrlms"),value:"ASC"},{label:(0,a.__)("DESC - highest to lowest values","amrlms"),value:"DESC"}],onChange:e=>k({progress_order:e})})));var S="";!0===y&&(S=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Attempts","placeholder: Quiz","amrlms"),c("quiz")),initialOpen:!1},(0,t.createElement)(s.TextControl,{label:(0,a.__)("per page","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: quiz_num.
// translators: placeholder: quiz_num.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: quiz_num","amrlms"),_("quiz_num")),value:w||"",min:0,max:100,type:"number",onChange:function(e){k(""!=e&&e<0?{quiz_num:"0"}:{quiz_num:e})}}),(0,t.createElement)(s.SelectControl,{key:"quiz_orderby",label:(0,a.__)("Order by","amrlms"),value:v,options:[{label:(0,a.__)("Date Taken (default) - Order by date taken","amrlms"),value:"taken"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>k({quiz_orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"quiz_order",label:(0,a.__)("Order","amrlms"),value:C,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>k({quiz_order:e})})));const z=(0,t.createElement)(r.InspectorControls,{key:"controls"},P,D,I,S,(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!x,onChange:e=>k({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:E||"",type:"number",onChange:function(e){k(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function B(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),$)}function q(e){return B()}return(0,t.createElement)("div",T,z,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:A,attributes:a,key:A,EmptyResponsePlaceholder:q})):B();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const G="amrlms/al-user-course-points",R=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS User %s Points","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(G,{title:R,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block shows the earned %s points for the user.","placeholder: Course","amrlms"),c("course")),icon:"chart-area",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{user_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string"},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{user_id:l,preview_show:n,preview_user_id:i},setAttributes:d}=e,u=(0,r.useBlockProps)(),c=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:l||"",type:"number",onChange:function(e){d(""!=e&&e<0?{user_id:"0"}:{user_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!n,onChange:e=>d({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:i||"",type:"number",onChange:function(e){d(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function _(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),R)}function h(e){return _()}return(0,t.createElement)("div",u,c,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:G,attributes:a,key:G,EmptyResponsePlaceholder:h})):_();var a},[e.attributes])))},save:e=>{delete e.attributes.preview_user_id}});const Q="amrlms/al-group-list",M=(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("Amr LMS %s List","placeholder: Group","amrlms"),c("group"));(0,l.registerBlockType)(Q,{title:M,description:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("This block shows a list of %s.","placeholder: Groups","amrlms"),c("groups")),icon:"list-view",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{orderby:{type:"string",default:"ID"},order:{type:"string",default:"DESC"},per_page:{type:"string",default:""},mygroups:{type:"string",default:""},status:{type:"array",default:["not_started","in_progress","completed"]},show_content:{type:"boolean",default:!0},show_thumbnail:{type:"boolean",default:!0},group_category_name:{type:"string",default:""},group_cat:{type:"string",default:""},group_categoryselector:{type:"boolean",default:!1},group_tag:{type:"string",default:""},group_tag_id:{type:"string",default:""},category_name:{type:"string",default:""},cat:{type:"string",default:""},categoryselector:{type:"boolean",default:!1},tag:{type:"string",default:""},tag_id:{type:"string",default:""},course_grid:{type:"boolean"},progress_bar:{type:"boolean",default:!1},col:{type:"integer",default:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default||3},price_type:{type:"array",default:["free","closed"]},preview_show:{type:"boolean",default:!0},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{orderby:l,order:n,per_page:i,mygroups:d,status:u,show_content:h,show_thumbnail:g,group_category_name:m,group_cat:b,group_categoryselector:f,group_tag:y,group_tag_id:w,category_name:v,cat:C,categoryselector:E,tag:x,tag_id:k,course_grid:T,progress_bar:P,col:D,preview_user_id:I,preview_show:S,example_show:z,price_type:B},setAttributes:q}=e,L=(0,r.useBlockProps)();let O="",U="",N="",A=!0;if(!0===amrlms_settings.plugins["amrlms-course-grid"].enabled){void 0===T||1!=T&&0!=T||(A=T);let e=!1;1==A&&(e=!0),N=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Grid Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Grid","amrlms"),checked:!!A,onChange:e=>q({course_grid:e})}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Progress Bar","amrlms"),checked:!!P,onChange:e=>q({progress_bar:e})}),(0,t.createElement)(s.RangeControl,{label:(0,a.__)("Columns","amrlms"),value:D||amrlms_settings.plugins["amrlms-course-grid"].enabled.col_default,min:1,max:amrlms_settings.plugins["amrlms-course-grid"].enabled.col_max,step:1,onChange:e=>q({col:e})}))}O=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Content","amrlms"),checked:!!h,onChange:e=>q({show_content:e})}),U=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Thumbnail","amrlms"),checked:!!g,onChange:e=>q({show_thumbnail:e})});let $="";""===amrlms_settings.settings.groups_cpt.public&&($=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Warning","amrlms"),opened:!0},(0,t.createElement)(s.TextControl,{help:(0,a.sprintf)(
// translators: placeholders: Groups, Groups.
// translators: placeholders: Groups, Groups.
(0,a._x)("%1$s are not public, please visit the %2$s Settings page and set them to Public to enable access on the front end.","placeholders: Groups, Groups","amrlms"),c("groups"),c("groups")),value:"",type:"hidden",className:"notice notice-error"})));const G=(0,t.createElement)(s.PanelBody,{className:"amrlms-block-controls-panel amrlms-block-controls-panel-al-group-list",title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.SelectControl,{key:"orderby",label:(0,a.__)("Order by","amrlms"),value:l,options:[{label:(0,a.__)("ID - Order by post id. (default)","amrlms"),value:"ID"},{label:(0,a.__)("Title - Order by post title","amrlms"),value:"title"},{label:(0,a.__)("Date - Order by post date","amrlms"),value:"date"},{label:(0,a.__)("Menu - Order by Page Order Value","amrlms"),value:"menu_order"}],onChange:e=>q({orderby:e})}),(0,t.createElement)(s.SelectControl,{key:"order",label:(0,a.__)("Order","amrlms"),value:n,options:[{label:(0,a.__)("DESC - highest to lowest values (default)","amrlms"),value:"DESC"},{label:(0,a.__)("ASC - lowest to highest values","amrlms"),value:"ASC"}],onChange:e=>q({order:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("%s per page","placeholder: Groups","amrlms"),c("groups")),help:(0,a.sprintf)(
// translators: placeholder: default per page.
// translators: placeholder: default per page.
(0,a._x)("Leave empty for default (%d) or 0 to show all items.","placeholder: default per page","amrlms"),_("per_page")),value:i||"",type:"number",onChange:function(e){q(""!=e&&e<0?{per_page:"0"}:{per_page:e})}}),(0,t.createElement)(s.SelectControl,{multiple:!0,key:"price_type",label:(0,a.sprintf)(
// translators: placeholder: Group Access Mode(s).
// translators: placeholder: Group Access Mode(s).
(0,a._x)("%s Access Mode(s)","placeholder: Group Access Mode(s)","amrlms"),c("group")),help:(0,a.__)("Ctrl+click to deselect selected items.","amrlms"),value:B,options:[{label:(0,a.__)("Free","amrlms"),value:"free"},{label:(0,a.__)("Closed","amrlms"),value:"closed"}],onChange:e=>q({price_type:e})}),(0,t.createElement)(s.SelectControl,{key:"mygroups",label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("My %s","placeholder: Groups","amrlms"),c("groups")),value:d,options:[{label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("Show All %s (default)","placeholder: Groups","amrlms"),c("groups")),value:""},{label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("Show Enrolled %s only","placeholder: Groups","amrlms"),c("groups")),value:"enrolled"},{label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("Show not-Enrolled %s only","placeholder: Groups","amrlms"),c("Groups")),value:"not-enrolled"}],onChange:e=>q({mygroups:e})}),"enrolled"===d&&(0,t.createElement)(s.SelectControl,{multiple:!0,key:"status",label:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("Enrolled %s Status","placeholder: Groups","amrlms"),c("groups")),value:u,options:[{label:(0,a.__)("Not Started","amrlms"),value:"not_started"},{label:(0,a.__)("In Progress","amrlms"),value:"in_progress"},{label:(0,a.__)("Completed","amrlms"),value:"completed"}],onChange:e=>q({status:e})}),O,U);let R="";if("yes"===amrlms_settings.settings.groups_taxonomies.al_group_category){let e=!1;""==m&&""==b||(e=!0),R=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Category Settings","placeholder: Group","amrlms"),c("group")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Category Slug","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned category slug.","placeholder: Groups","amrlms"),c("groups")),value:m||"",onChange:e=>q({group_category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Category ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Groups","amrlms"),c("groups")),value:b||"",type:"number",onChange:function(e){q(""!=e&&e<0?{group_cat:"0"}:{group_cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Category Selector","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows a %s category dropdown.","placeholder: Groups","amrlms"),c("groups")),checked:!!f,onChange:e=>q({group_categoryselector:e})}))}let V="";if("yes"===amrlms_settings.settings.groups_taxonomies.al_group_tag){let e=!1;""==y&&""==w||(e=!0),V=(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Tag Settings","placeholder: Group","amrlms"),c("group")),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Tag Slug","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned tag slug.","placeholder: Groups","amrlms"),c("groups")),value:y||"",onChange:e=>q({group_tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Tag ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned tag ID.","placeholder: Groups","amrlms"),c("groups")),value:w||"",type:"number",onChange:function(e){q(""!=e&&e<0?{group_tag_id:"0"}:{group_tag_id:e})}}))}let W="";if("yes"===amrlms_settings.settings.groups_taxonomies.wp_post_category){let e=!1;""==v&&""==C||(e=!0),W=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Category Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Category Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned WP Category slug.","placeholder: Groups","amrlms"),c("groups")),value:v||"",onChange:e=>q({category_name:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Category ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned category ID.","placeholder: Groups","amrlms"),c("groups")),value:C||"",type:"number",onChange:function(e){q(""!=e&&e<0?{cat:"0"}:{cat:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("WP Category Selector","amrlms"),help:(0,a.__)("shows a WP category dropdown.","amrlms"),checked:!!E,onChange:e=>q({categoryselector:e})}))}let j="";if("yes"===amrlms_settings.settings.groups_taxonomies.wp_post_tag){let e=!1;""==x&&""==k||(e=!0),j=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("WP Tag Settings","amrlms"),initialOpen:e},(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag Slug","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned WP tag slug.","placeholder: Groups","amrlms"),c("groups")),value:x||"",onChange:e=>q({tag:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("WP Tag ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("shows %s with mentioned WP tag ID.","placeholder: Groups","amrlms"),c("groups")),value:k||"",type:"number",onChange:function(e){q(""!=e&&e<0?{tag_id:"0"}:{tag_id:e})}}))}const F=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!S,onChange:e=>q({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:I||"",type:"number",onChange:function(e){q(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),H=(0,t.createElement)(r.InspectorControls,{key:"controls"},$,G,N,R,V,W,j,F);function Y(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),M)}function Z(e){return Y()}return(0,t.createElement)("div",L,H,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:Q,attributes:a,key:Q,EmptyResponsePlaceholder:Z})):Y();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const V="amrlms/al-user-groups",W=(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("Amr LMS User %s","placeholder: Groups","amrlms"),c("groups"));(0,l.registerBlockType)(V,{title:W,description:(0,a.sprintf)(
// translators: placeholder: Groups.
// translators: placeholder: Groups.
(0,a._x)("This block displays the list of %s users are assigned to as users or leaders.","placeholder: Groups","amrlms"),c("groups")),icon:"groups",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{user_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string"},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{user_id:l,preview_user_id:n,preview_show:i},setAttributes:d}=e,u=(0,r.useBlockProps)();let _="";""===amrlms_settings.settings.groups_cpt.public&&(_=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Warning","amrlms"),opened:!0},(0,t.createElement)(s.TextControl,{help:(0,a.sprintf)(
// translators: placeholders: Groups, Groups.
// translators: placeholders: Groups, Groups.
(0,a._x)("%1$s are not public, please visit the %2$s Settings page and set them to Public to enable access on the front end.","placeholders: Groups, Groups","amrlms"),c("groups"),c("groups")),value:"",type:"hidden",className:"notice notice-error"})));const h=(0,t.createElement)(r.InspectorControls,{key:"controls"},_,(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:l||"",type:"number",onChange:function(e){d(""!=e&&e<0?{user_id:"0"}:{user_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!i,onChange:e=>d({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:n||"",type:"number",onChange:function(e){d(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function g(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),W)}function m(e){return g()}return(0,t.createElement)("div",u,h,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:V,attributes:a,key:V,EmptyResponsePlaceholder:m})):g();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const j=(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("Amr LMS %s","placeholder: Group","amrlms"),c("group"));(0,l.registerBlockType)("amrlms/al-group",{title:j,description:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("This block shows the content if the user is enrolled into the %s.","placeholder: Group","amrlms"),c("group")),icon:"groups",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{group_id:{type:"string"},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{group_id:l,user_id:n,autop:o},setAttributes:i}=e,d=(0,r.useBlockProps)(),u=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID (required)","placeholder: Group","amrlms"),c("group")),value:l||"",type:"number",onChange:function(e){i(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){i(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!o,onChange:e=>i({autop:e})})));let p="";return 0==h(l)&&(p=(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID is required.","placeholder: Group","amrlms"),c("group"))),p.length&&(p=(0,t.createElement)("span",{className:"amrlms-block-error-message"},p)),(0,t.createElement)("div",d,u,(0,t.createElement)("span",{className:"amrlms-inner-header"},j),(0,t.createElement)("div",{className:"amrlms-block-inner"},p,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const F="amrlms/al-payment-buttons",H=(0,a.__)("Amr LMS Payment Buttons","amrlms");(0,l.registerBlockType)(F,{title:H,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays the %s payment buttons","placeholder: Course","amrlms"),c("course")),icon:"cart",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{display_type:{type:"string",default:""},course_id:{type:"string"},group_id:{type:"string"},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{display_type:l,course_id:n,group_id:i,preview_show:d,preview_user_id:u},setAttributes:_}=e,h=(0,r.useBlockProps)();var g,m;g=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"}],help:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Leave blank to show the default %1$s or %2$s content table.","placeholders: Course, Group","amrlms"),c("course"),c("group")),onChange:e=>_({display_type:e})}),"amrlms-courses"===l?(_({group_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:n||"",type:"number",onChange:function(e){_(""!=e&&e<0?{course_id:"0"}:{course_id:e})}})):"groups"===l&&(_({course_id:""}),m=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:i||"",type:"number",onChange:function(e){_(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}));const b=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},g,m),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!d,onChange:e=>_({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID for preview.","amrlms"),value:u||"",type:"number",onChange:function(e){_(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function f(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),H)}function y(e){return f()}return(0,t.createElement)("div",h,b,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:F,attributes:a,key:F,EmptyResponsePlaceholder:y})):f();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const Y="amrlms/al-course-content",Z=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Content","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(Y,{title:Z,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays the %s Content table.","placeholder: Course","amrlms"),c("course")),icon:"format-aside",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{display_type:{type:"string",default:""},course_id:{type:"string",default:""},post_id:{type:"string",default:""},group_id:{type:"string",default:""},per_page:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{display_type:l,course_id:n,post_id:i,group_id:d,per_page:u,preview_show:_,preview_user_id:h,example_show:g},setAttributes:b}=e,f=(0,r.useBlockProps)();var y,w;y=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"}],help:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Leave blank to show the default %1$s or %2$s content table.","placeholders: Course, Group","amrlms"),c("course"),c("group")),onChange:e=>b({display_type:e})}),"amrlms-courses"===l?(b({group_id:""}),w=(0,t.createElement)(React.Fragment,null,(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:n||"",type:"number",onChange:function(e){b(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Step ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single Step ID. Leave blank if used within a %1$s or 0 to always show %2$s content table.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:i||"",type:"number",onChange:function(e){b(""!=e&&e<0?{post_id:"0"}:{post_id:e})}}))):"groups"===l&&(b({course_id:""}),b({post_id:""}),w=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:d||"",type:"number",onChange:function(e){b(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}));const v=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},y,w,(0,t.createElement)(s.TextControl,{label:(0,a.__)("Items per page","amrlms"),help:(0,a.__)("Leave empty for default or 0 to show all items.","amrlms"),value:u||"",type:"number",onChange:function(e){b(""!=e&&e<0?{per_page:"0"}:{per_page:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!_,onChange:e=>b({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID for preview.","amrlms"),value:h||"",type:"number",onChange:function(e){b(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function C(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),Z)}function E(e){return C()}return(0,t.createElement)("div",f,v,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:Y,attributes:a,key:Y,EmptyResponsePlaceholder:E})):C();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const J="amrlms/al-course-expire-status",K=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Expire Status","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(J,{title:K,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays the user %s access expire date.","placeholders: Course","amrlms"),c("course")),icon:"clock",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},user_id:{type:"string",default:""},label_before:{type:"string",default:""},label_after:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:function(e){let{attributes:{course_id:l}}=e;const{attributes:{user_id:n,label_before:i,label_after:d,preview_show:u,preview_user_id:_,example_show:h},setAttributes:g}=e,m=(0,r.useBlockProps)(),b=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){g(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){g(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Label Before Expire","amrlms"),help:(0,a.__)("The label prefix shown before the access expires","amrlms"),value:i||"",onChange:e=>g({label_before:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Label After Expire","amrlms"),help:(0,a.__)("The label prefix shown after access has expired","amrlms"),value:d||"",onChange:e=>g({label_after:e})})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!u,onChange:e=>g({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:_||"",type:"number",onChange:function(e){g(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function f(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),K)}function y(e){return f()}return(0,t.createElement)("div",m,b,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:J,attributes:a,key:J,EmptyResponsePlaceholder:y})):f();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const X="amrlms/al-certificate",ee=(0,a.__)("Amr LMS Certificate","amrlms");(0,l.registerBlockType)(X,{title:ee,description:(0,a.__)("This shortcode shows a Certificate download link.","amrlms"),icon:"welcome-learn-more",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,example:{attributes:{example_show:1}},attributes:{display_type:{type:"string",default:""},course_id:{type:"string",default:""},group_id:{type:"string",default:""},quiz_id:{type:"string",default:""},user_id:{type:"string",default:""},display_as:{type:"string",default:""},label:{type:"string",default:""},class_html:{type:"string",default:""},context:{type:"string",default:""},callback:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{display_type:l,course_id:n,group_id:i,quiz_id:d,user_id:u,display_as:_,label:h,class_html:g,context:b,callback:f,preview_show:y,preview_user_id:w,example_show:v},title:C,setAttributes:E}=e,x=(0,r.useBlockProps)();var k,T,P;""==_&&("amrlms-courses"!=p("post_type")&&"groups"!=p("post_type")||E({display_as:"banner"})),k=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,help:(0,a.sprintf)(
// translators: placeholders: Course, Group, Quiz.
// translators: placeholders: Course, Group, Quiz.
(0,a._x)("Require if not used within a %1$s, %2$s, or %3$s. Or to override default display.","placeholders: Course, Group, Quiz","amrlms"),c("course"),c("group"),c("quiz")),options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"},{label:c("quiz"),value:"amrlms-quiz"}],onChange:e=>E({display_type:e})}),"amrlms-courses"===l?(E({group_id:""}),E({quiz_id:""}),T=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Enter single %s ID.","placeholder: Course","amrlms"),c("course")),value:n||"",type:"number",onChange:function(e){E(""!=e&&e<0?{course_id:"0"}:{course_id:e})}})):"groups"===l?(E({course_id:""}),E({quiz_id:""}),T=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("Enter single %s ID.","placeholder: Group","amrlms"),c("group")),value:i||"",type:"number",onChange:function(e){E(""!=e&&e<0?{group_id:"0"}:{group_id:e})}})):"amrlms-quiz"===l&&(E({group_id:""}),T=(0,t.createElement)(React.Fragment,null,(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Enter single %s ID.","placeholder: Quiz","amrlms"),c("quiz")),value:d||"",type:"number",onChange:function(e){E(""!=e&&e<0?{quiz_id:"0"}:{quiz_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Quiz, Course.
// translators: placeholders: Course, Quiz, Course.
(0,a._x)("Enter single %1$s ID. Required if %2$s is within a %3$s","placeholders: Course, Quiz, Course","amrlms"),c("course"),c("quiz"),c("course")),value:n||"",type:"number",onChange:function(e){E(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}))),"button"==_&&(P=(0,t.createElement)(React.Fragment,null,(0,t.createElement)(s.TextControl,{label:(0,a.__)("Label","amrlms"),help:(0,a.__)("Label for link shown to user","amrlms"),value:h||"",onChange:e=>E({label:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Class","amrlms"),help:(0,a.__)("HTML class for link element","amrlms"),value:g||"",onChange:e=>E({class_html:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Context","amrlms"),help:(0,a.__)("User defined value to be passed into shortcode handler","amrlms"),value:b||"",onChange:e=>E({context:e})}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Callback","amrlms"),help:(0,a.__)("Custom callback function to be used instead of default output","amrlms"),value:f||"",onChange:e=>E({callback:e})})));const D=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},k,T,(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:u||"",type:"number",onChange:function(e){E(""!=e&&e<0?{user_id:"0"}:{user_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Advanced","amrlms"),initialOpen:!1},(0,t.createElement)(s.SelectControl,{key:"display_as",label:(0,a.__)("Displayed as","amrlms"),help:(0,a.__)("Display as Button or Banner","amrlms"),value:_||"button",options:[{label:(0,a.__)("Button","amrlms"),value:"button"},{label:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Banner (%1$s or %2$s only)","placeholders: Course, Group","amrlms"),c("course"),c("group")),value:"banner"}],onChange:e=>E({display_as:e})}),P),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!y,onChange:e=>E({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID for preview.","amrlms"),value:w||"",type:"number",onChange:function(e){E(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function I(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),ee)}function S(e){return I()}return(0,t.createElement)("div",x,D,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:X,attributes:a,key:X,EmptyResponsePlaceholder:S})):I();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const te=(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Amr LMS %s Complete","placeholder: Quiz","amrlms"),c("quiz"));(0,l.registerBlockType)("amrlms/al-quiz-complete",{title:te,description:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("This block shows the content if the user has completed the %s.","placeholder: Quiz","amrlms"),c("quiz")),icon:"star-filled",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},quiz_id:{type:"string",default:""},user_id:{type:"string",default:""},autop:{type:"boolean",default:!0}},edit:e=>{const{attributes:{course_id:l,quiz_id:n,user_id:o,autop:i},setAttributes:d}=e,u=(0,r.useBlockProps)(),_=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholders: Quiz, Quiz.
// translators: placeholders: Quiz, Quiz.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Quiz, Quiz","amrlms"),c("quiz"),c("quiz")),value:n||"",type:"number",onChange:function(e){d(""!=e&&e<0?{quiz_id:"0"}:{quiz_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){d(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:o||"",type:"number",onChange:function(e){d(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),checked:!!i,onChange:e=>d({autop:e})})));let g="",m=h(n);return 0===m&&("amrlms-quiz"===p("post_type")&&(m=p("post_id"),m=h(m)),0==m&&(g=(0,a.sprintf)(
// translators: placeholders: Quiz, Quiz.
// translators: placeholders: Quiz, Quiz.
(0,a._x)("%1$s ID is required when not used within a %2$s.","placeholders: Quiz, Quiz","amrlms"),c("quiz"),c("quiz")))),g.length&&(g=(0,t.createElement)("span",{className:"amrlms-block-error-message"},g)),(0,t.createElement)("div",u,_,(0,t.createElement)("span",{className:"amrlms-inner-header"},te),(0,t.createElement)("div",{className:"amrlms-block-inner"},g,(0,t.createElement)(r.InnerBlocks,null)))},save:e=>(0,t.createElement)(r.InnerBlocks.Content,null)});const ae="amrlms/al-courseinfo",le=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Info [courseinfo]","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(ae,{title:le,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays %s related information","placeholder: Course","amrlms"),c("course")),icon:"analytics",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{show:{type:"string"},course_id:{type:"string",default:""},user_id:{type:"string",default:""},format:{type:"string"},seconds_format:{type:"string"},decimals:{type:"string"},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{course_id:l,show:n,user_id:i,format:d,seconds_format:u,decimals:_,preview_show:h,preview_user_id:g},setAttributes:m}=e,b=(0,r.useBlockProps)(),f=(0,t.createElement)(s.SelectControl,{key:"show",value:n||"course_title",label:(0,a.__)("Show","amrlms"),options:[{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Title","placeholder: Course","amrlms"),c("course")),value:"course_title"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s URL","placeholder: Course","amrlms"),c("course")),value:"course_url"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Points","placeholder: Course","amrlms"),c("course")),value:"course_points"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Price","placeholder: Course","amrlms"),c("course")),value:"course_price"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Price Type","placeholder: Course","amrlms"),c("course")),value:"course_price_type"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Enrolled Users Count","placeholder: Course","amrlms"),c("course")),value:"course_users_count"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Total User %s Points","placeholder: Course","amrlms"),c("course")),value:"user_course_points"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Total User %s Time","placeholder: Course","amrlms"),c("course")),value:"user_course_time"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Completed On (date)","placeholder: Course","amrlms"),c("course")),value:"completed_on"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Enrolled On (date)","placeholder: Course","amrlms"),c("course")),value:"enrolled_on"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Cumulative %s Score","placeholder: Quizzes","amrlms"),c("quizzes")),value:"cumulative_score"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Cumulative %s Points","placeholder: Quizzes","amrlms"),c("quizzes")),value:"cumulative_points"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Possible Cumulative %s Total Points","placeholder: Quizzes","amrlms"),c("quizzes")),value:"cumulative_total_points"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Cumulative %s Percentage","placeholder: Quizzes","amrlms"),c("quizzes")),value:"cumulative_percentage"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Cumulative %s Time Spent","placeholder: Quizzes","amrlms"),c("quizzes")),value:"cumulative_timespent"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Aggregate %s Percentage","placeholder: Quizzes","amrlms"),c("quizzes")),value:"aggregate_percentage"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Aggregate %s Score","placeholder: Quizzes","amrlms"),c("quizzes")),value:"aggregate_score"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Aggregate %s Points","placeholder: Quizzes","amrlms"),c("quizzes")),value:"aggregate_points"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Possible Aggregate %s Total Points","placeholder: Quizzes","amrlms"),c("quizzes")),value:"aggregate_total_points"},{label:(0,a.sprintf)(
// translators: placeholder: Quizzes.
// translators: placeholder: Quizzes.
(0,a._x)("Aggregate %s Time Spent","placeholder: Quizzes","amrlms"),c("quizzes")),value:"aggregate_timespent"}],onChange:e=>m({show:e})}),y=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s or certificate.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){m(""!=e&&e<0?{course_id:"0"}:{course_id:e})}});let w="";["user_course_points","user_course_time","completed_on","enrolled_on","cumulative_score","cumulative_points","cumulative_total_points","cumulative_percentage","cumulative_timespent","aggregate_percentage","aggregate_score","aggregate_points","aggregate_total_points","aggregate_timespent"].includes(n)&&(w=(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:i||"",type:"number",onChange:function(e){m(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}));let v="";"completed_on"!=n&&"enrolled_on"!=n||(v=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Format","amrlms"),help:(0,a.__)('This can be used to change the date format. Default: "F j, Y, g:i a.',"amrlms"),value:d||"",onChange:e=>m({format:e})}));let C="";"user_course_time"==n&&(C=(0,t.createElement)(s.SelectControl,{key:"seconds_format",value:u,label:(0,a.__)("Seconds Format","amrlms"),options:[{label:(0,a.__)("Time - 20min 49sec","amrlms"),value:"time"},{label:(0,a.__)("Seconds - 1436","amrlms"),value:"seconds"}],onChange:e=>m({seconds_format:e})}));let E="";"course_points"!=n&&"user_course_points"!=n||(E=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Decimals","amrlms"),help:(0,a.__)("Number of decimal places to show. Default is 2.","amrlms"),value:_||"",type:"number",onChange:function(e){m(""!=e&&e<0?{decimals:"0"}:{decimals:e})}}));const x=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!h,onChange:e=>m({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:g||"",type:"number",onChange:function(e){m(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),k=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},y,w,f,v,C,E),x);function T(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),le)}function P(e){return T()}return(0,t.createElement)("div",b,k,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:ae,attributes:a,key:ae,EmptyResponsePlaceholder:P})):T();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const re="amrlms/al-quizinfo",se=(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Amr LMS %s Info [quizinfo]","placeholder: Quiz","amrlms"),c("quiz"));(0,l.registerBlockType)(re,{title:se,description:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("This block displays %s related information","placeholder: Quiz","amrlms"),c("quiz")),icon:"analytics",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{show:{type:"string",default:"quiz_title"},quiz_id:{type:"string",default:""},user_id:{type:"string",default:""},format:{type:"string"},fieal_id:{type:"string"},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{quiz_id:l,user_id:n,timestamp:i,show:d,format:u,fieal_id:_,preview_show:h,preview_user_id:g},setAttributes:m}=e,b=(0,r.useBlockProps)(),f=(0,t.createElement)(s.SelectControl,{key:"show",value:d||"quiz_title",label:(0,a.__)("Show","amrlms"),options:[{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Title","placeholder: Quiz","amrlms"),c("quiz")),value:"quiz_title"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Score","placeholder: Quiz","amrlms"),c("quiz")),value:"score"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Count","placeholder: Quiz","amrlms"),c("quiz")),value:"count"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Pass","placeholder: Quiz","amrlms"),c("quiz")),value:"pass"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Timestamp","placeholder: Quiz","amrlms"),c("quiz")),value:"timestamp"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Points","placeholder: Quiz","amrlms"),c("quiz")),value:"points"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Total Points","placeholder: Quiz","amrlms"),c("quiz")),value:"total_points"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Percentage","placeholder: Quiz","amrlms"),c("quiz")),value:"percentage"},{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s Title","placeholder: Course","amrlms"),c("course")),value:"course_title"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Time Spent","placeholder: Quiz","amrlms"),c("quiz")),value:"timespent"},{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s Form Field","placeholder: Quiz","amrlms"),c("quiz")),value:"field"}],onChange:e=>m({show:e})});let y="";"field"==d&&(y=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Custom Field ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("The Field ID is shown on the %s Custom Fields table.","placeholder: Quiz","amrlms"),c("quiz")),value:_||"",onChange:e=>m({fieal_id:e})}));let w="";"timestamp"!=d&&"field"!=d||(w=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Format","amrlms"),help:(0,a.__)("This can be used to change the date format. Default: F j, Y, g:i a.","amrlms"),value:u||"",onChange:e=>m({format:e})}));const v=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},f,y,w,(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("%s ID","placeholder: Quiz","amrlms"),c("quiz")),help:(0,a.sprintf)(
// translators: placeholders: Quiz, Quiz.
// translators: placeholders: Quiz, Quiz.
(0,a._x)("Enter a single %1$s ID. Leave blank if used within a %2$s or Certificate.","placeholders: Quiz, Quiz","amrlms"),c("quiz"),c("quiz")),value:l||"",type:"number",onChange:function(e){m(""!=e&&e<0?{quiz_id:"0"}:{quiz_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)("Enter a single User ID. Leave blank if used within a %s or Certificate.","placeholder: Quiz","amrlms"),c("quiz")),value:n||"",type:"number",onChange:function(e){m(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Attempt timestamp","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Quiz.
// translators: placeholder: Quiz.
(0,a._x)('Single %s attempt timestamp. See WP user profile "#" link on attempt row. Leave blank to use latest attempt or within a Certificate.',"placeholder: Quiz","amrlms"),c("quiz")),value:i||"",onChange:function(e){if(e.length&&e.startsWith("data:quizinfo:",0)){var t=e.split(":");if(t.length>2){var a="";for(let e=2;e<t.length;e++)""!=a?("quiz_id"==a?m({quiz_id:t[e]}):"user_id"==a?m({user_id:t[e]}):"time"==a&&m({timestamp:t[e]}),a=""):"quiz"==t[e]?a="quiz_id":"user"==t[e]?a="user_id":"time"==t[e]&&(a="time")}}}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!h,onChange:e=>m({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:g||"",type:"number",onChange:function(e){m(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function C(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),se)}function E(e){return C()}return(0,t.createElement)("div",b,v,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:re,attributes:a,key:re,EmptyResponsePlaceholder:E})):C();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const ne="amrlms/al-groupinfo",oe=(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("Amr LMS %s Info [groupinfo]","placeholder: Group","amrlms"),c("group"));(0,l.registerBlockType)(ne,{title:oe,description:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("This block displays %s related information","placeholder: Group","amrlms"),c("group")),icon:"analytics",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{show:{type:"string"},group_id:{type:"string",default:""},user_id:{type:"string",default:""},format:{type:"string"},decimals:{type:"string"},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{group_id:l,show:n,user_id:i,format:d,decimals:u,preview_show:_,preview_user_id:h},setAttributes:g}=e,m=(0,r.useBlockProps)(),b=(0,t.createElement)(s.SelectControl,{key:"show",value:n,label:(0,a.__)("Show","amrlms"),options:[{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Title","placeholder: Group","amrlms"),c("group")),value:"group_title"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s URL","placeholder: Group","amrlms"),c("group")),value:"group_url"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Price","placeholder: Group","amrlms"),c("group")),value:"group_price"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Price Type","placeholder: Group","amrlms"),c("group")),value:"group_price_type"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Enrolled Users Count","placeholder: Group","amrlms"),c("group")),value:"group_users_count"},{label:(0,a.sprintf)(
// translators: placeholders: Group, Courses.
// translators: placeholders: Group, Courses.
(0,a._x)("%1$s %2$s Count","placeholders: Group, Courses","amrlms"),c("group"),c("courses")),value:"group_courses_count"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("User %s Status","placeholder: Group","amrlms"),c("group")),value:"user_group_status"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Completed On (date)","placeholder: Group","amrlms"),c("group")),value:"completed_on"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Enrolled On (date)","placeholder: Group","amrlms"),c("group")),value:"enrolled_on"},{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s Completed Percentage","placeholder: Group","amrlms"),c("group")),value:"percent_completed"}],onChange:e=>g({show:e})}),f=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:l||"",type:"number",onChange:function(e){g(""!=e&&e<0?{group_id:"0"}:{group_id:e})}});let y="";["user_group_status","completed_on","enrolled_on","percent_completed"].includes(n)&&(y=(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:i||"",type:"number",onChange:function(e){g(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}));let w="";["completed_on","enrolled_on"].includes(n)&&(w=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Format","amrlms"),help:(0,a.__)('This can be used to change the date format. Default: "F j, Y, g:i a.',"amrlms"),value:d||"",onChange:e=>g({format:e})}));let v="";["percent_completed"].includes(n)&&(v=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Decimals","amrlms"),help:(0,a.__)("Number of decimal places to show. Default is 2.","amrlms"),value:u||"",type:"number",onChange:function(e){g(""!=e&&e<0?{decimals:"0"}:{decimals:e})}}));const C=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!_,onChange:e=>g({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:h||"",type:"number",onChange:function(e){g(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),E=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},f,y,b,w,v),C);function x(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),oe)}function k(e){return x()}return(0,t.createElement)("div",m,E,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:ne,attributes:a,key:ne,EmptyResponsePlaceholder:k})):x();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const ie="amrlms/al-usermeta",de=(0,a.__)("Amr LMS User meta","amrlms");(0,l.registerBlockType)(ie,{title:de,description:(0,a.__)("This block displays User meta field","amrlms"),icon:"id",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{field:{type:"string",default:"user_login"},user_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{field:l,user_id:n,preview_show:i,preview_user_id:d},setAttributes:u}=e,c=(0,r.useBlockProps)(),_=(0,t.createElement)(s.SelectControl,{key:"field",value:l,label:(0,a.__)("Field","amrlms"),options:[{label:(0,a.__)("User Login","amrlms"),value:"user_login"},{label:(0,a.__)("User First Name","amrlms"),value:"first_name"},{label:(0,a.__)("User Last Name","amrlms"),value:"last_name"},{label:(0,a.__)("User First and Last Name","amrlms"),value:"first_last_name"},{label:(0,a.__)("User Display Name","amrlms"),value:"display_name"},{label:(0,a.__)("User Nicename","amrlms"),value:"user_nicename"},{label:(0,a.__)("User Nickname","amrlms"),value:"nickname"},{label:(0,a.__)("User Email","amrlms"),value:"user_email"},{label:(0,a.__)("User URL","amrlms"),value:"user_url"},{label:(0,a.__)("User Description","amrlms"),value:"description"}],onChange:e=>u({field:e})}),h=(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:n||"",type:"number",onChange:function(e){u(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),g=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!i,onChange:e=>u({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:d||"",type:"number",onChange:function(e){u(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),m=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},h,_),g);function b(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),de)}function f(e){return b()}return(0,t.createElement)("div",c,m,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:ie,attributes:a,key:ie,EmptyResponsePlaceholder:f})):b();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const ue="amrlms/al-registration",ce=(0,a.__)("Amr LMS Registration","amrlms");(0,l.registerBlockType)(ue,{title:ce,description:(0,a.__)("Shows the registration form","amrlms"),icon:"id-alt",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{width:{type:"string"},example_show:{type:"boolean",default:1},preview_show:{type:"boolean",default:!0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{preview_show:l,example_show:n,width:i},setAttributes:d}=e,u=(0,r.useBlockProps)(),c=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Styling","amrlms"),initialOpen:!0},(0,t.createElement)(s.TextControl,{label:(0,a.__)("Form Width","amrlms"),help:(0,a.__)("Sets the width of the registration form.","amrlms"),value:i||"",type:"string",onChange:e=>d({width:e})})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!l,onChange:e=>d({preview_show:e})})));function _(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),ce)}function h(e){return _()}return(0,t.createElement)("div",u,c,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:ue,attributes:a,key:ue,EmptyResponsePlaceholder:h})):_();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const pe="amrlms/al-infobar",_e=(0,a.__)("Amr LMS Infobar","amrlms");(0,l.registerBlockType)(pe,{title:_e,description:(0,a.__)("This block displays an Infobar for a specific Amr LMS related post.","amrlms"),icon:"welcome-widgets-menus",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{display_type:{type:"string",default:""},course_id:{type:"string",default:""},post_id:{type:"string",default:""},group_id:{type:"string",default:""},user_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_user_id:{type:"string",default:""},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{display_type:l,course_id:n,post_id:i,group_id:d,user_id:u,preview_show:_,preview_user_id:h},setAttributes:g}=e,b=(0,r.useBlockProps)();var f,y;f=(0,t.createElement)(s.SelectControl,{key:"display_type",label:(0,a.__)("Display Type","amrlms"),value:l,help:(0,a.sprintf)(
// translators: placeholders: Course, Group.
// translators: placeholders: Course, Group.
(0,a._x)("Require if not used within a %1$s or %2$s. Or to override default display.","placeholders: Course, Group","amrlms"),c("course"),c("group")),options:[{label:(0,a.__)("Select a Display Type","amrlms"),value:""},{label:c("course"),value:"amrlms-courses"},{label:c("group"),value:"groups"}],onChange:e=>g({display_type:e})}),"amrlms-courses"===l?(g({group_id:""}),y=(0,t.createElement)(React.Fragment,null,(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:n||"",type:"number",onChange:function(e){g(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Step ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single Step ID. Leave blank if used within a %1$s step.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:i||"",type:"number",onChange:function(e){g(""!=e&&e<0?{post_id:"0"}:{post_id:e})}}))):"groups"===l&&(g({course_id:""}),g({post_id:""}),y=(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Group.
// translators: placeholder: Group.
(0,a._x)("%s ID","placeholder: Group","amrlms"),c("group")),help:(0,a.sprintf)(
// translators: placeholders: Group, Group.
// translators: placeholders: Group, Group.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Group, Group","amrlms"),c("group"),c("group")),value:d||"",type:"number",onChange:function(e){g(""!=e&&e<0?{group_id:"0"}:{group_id:e})}}));const w=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},f,y,(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("Enter specific User ID. Leave blank for current User.","amrlms"),value:u||"",type:"number",onChange:function(e){g(""!=e&&e<0?{user_id:"0"}:{user_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!_,onChange:e=>g({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID for preview.","amrlms"),value:h||"",type:"number",onChange:function(e){g(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})));function v(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),_e)}function C(e){return v()}return(0,t.createElement)("div",b,w,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:pe,attributes:a,key:pe,EmptyResponsePlaceholder:C})):v();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const he="amrlms/al-materials",ge=(0,a.__)("Amr LMS Materials","amrlms");(0,l.registerBlockType)(he,{title:ge,description:(0,a.__)("This block displays the materials for a specific Amr LMS related post.","amrlms"),icon:"text",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{post_id:{type:"string",default:""},autop:{type:"string",default:"true"},preview_show:{type:"boolean",default:1},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{post_id:l,autop:n,preview_show:i},setAttributes:d}=e,u=(0,r.useBlockProps)(),c=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Post ID","amrlms"),help:(0,a.__)("Enter a Post ID of the Amr LMS post that you want to display materials for.","amrlms"),value:l||"",type:"number",onChange:function(e){d(""!=e&&e<0?{post_id:"0"}:{post_id:e})}}),_=(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Auto Paragraph","amrlms"),help:(0,a.__)("Whether to format materials content using wpautop.","amrlms"),checked:!!n,onChange:e=>d({autop:e})}),h=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!i,onChange:e=>d({preview_show:e})})),g=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},c,_),h);function b(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),ge)}function f(e){return b()}return(0,t.createElement)("div",u,g,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:he,attributes:a,key:he,EmptyResponsePlaceholder:f})):b();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const me="amrlms/al-user-status",be=(0,a.__)("Amr LMS User Status");(0,l.registerBlockType)(me,{title:be,description:(0,a.__)("This block displays information of enrolled courses and their progress for a user. Defaults to current logged in user if no ID specified.","amrlms"),icon:"analytics",category:"amrlms-blocks",supports:{customClassName:!1},apiVersion:3,attributes:{user_id:{type:"string",default:""},registered_num:{type:"string",default:""},registered_order_by:{type:"string"},registered_order:{type:"string"},preview_show:{type:"boolean",default:!0},preview_user_id:{type:"string",default:""},isblock:{type:"boolean",default:1},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{user_id:l,registered_num:n,registered_order_by:i,registered_order:d,preview_show:u,preview_user_id:c,isblock:_},setAttributes:h}=e,g=(0,r.useBlockProps)(),b=(0,t.createElement)(s.TextControl,{label:(0,a.__)("User ID","amrlms"),help:(0,a.__)("ID of the user to display information for.","amrlms"),value:l||"",type:"number",onChange:function(e){h(""!=e&&e<0?{user_id:"0"}:{user_id:e})}}),f=(0,t.createElement)(s.TextControl,{label:(0,a.__)("Courses per page","amrlms"),help:(0,a.__)("Number of courses to display per page. Set to 0 for no pagination.","amrlms"),value:n||"",type:"number",onChange:function(e){h(""!=e&&e<0?{registered_num:"0"}:{registered_num:e})}}),y=(0,t.createElement)(s.SelectControl,{key:"registered_order_by",value:i,label:(0,a.__)("Order By","amrlms"),options:[{label:(0,a.__)("Title","amrlms"),value:"post_title"},{label:(0,a.__)("ID","amrlms"),value:"post_id"},{label:(0,a.__)("Date","amrlms"),value:"post_date"},{label:(0,a.__)("Menu","amrlms"),value:"menu_order"}],onChange:e=>h({registered_order_by:e})}),w=(0,t.createElement)(s.SelectControl,{key:"registered_order",value:d,label:(0,a.__)("Order","amrlms"),options:[{label:(0,a.__)("ASC (default)","amrlms"),value:"ASC"},{label:(0,a.__)("DESC","amrlms"),value:"DESC"}],onChange:e=>h({registered_order:e})}),v=(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!u,onChange:e=>h({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Preview User ID","amrlms"),help:(0,a.__)("Enter a User ID to test preview","amrlms"),value:c||"",type:"number",onChange:function(e){h(""!=e&&e<0?{preview_user_id:"0"}:{preview_user_id:e})}})),C=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},b,f,y,w),v);function E(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),be)}function x(e){return E()}return(0,t.createElement)("div",g,C,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:me,attributes:a,key:me,EmptyResponsePlaceholder:x})):E();var a},[e.attributes])))},save:function(e){delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const fe="amrlms/al-navigation",ye=(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Amr LMS %s Navigation","placeholder: Course","amrlms"),c("course"));(0,l.registerBlockType)(fe,{title:ye,description:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("This block displays the %s Navigation.","placeholder: Course","amrlms"),c("course")),icon:"format-aside",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{course_id:{type:"string",default:""},post_id:{type:"string",default:""},preview_show:{type:"boolean",default:1},preview_post_id:{type:"string",default:""},example_show:{type:"boolean",default:0},editing_post_meta:{type:"object"}},edit:e=>{const{attributes:{course_id:l,post_id:n,preview_show:i,preview_post_id:d,example_show:u},setAttributes:_}=e,h=(0,r.useBlockProps)(),g=(0,t.createElement)(r.InspectorControls,{key:"controls"},m(),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Settings","amrlms")},(0,t.createElement)(s.TextControl,{label:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("%s ID","placeholder: Course","amrlms"),c("course")),help:(0,a.sprintf)(
// translators: placeholders: Course, Course.
// translators: placeholders: Course, Course.
(0,a._x)("Enter single %1$s ID. Leave blank if used within a %2$s.","placeholders: Course, Course","amrlms"),c("course"),c("course")),value:l||"",type:"number",onChange:function(e){_(""!=e&&e<0?{course_id:"0"}:{course_id:e})}}),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Step ID","amrlms"),help:(0,a.sprintf)(
// translators: placeholder: Course.
// translators: placeholder: Course.
(0,a._x)("Enter single Step ID. Leave blank if used within a %s.","placeholder: Course","amrlms"),c("course")),value:n||"",type:"number",onChange:function(e){_(""!=e&&e<0?{post_id:"0"}:{post_id:e})}})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!i,onChange:e=>_({preview_show:e})}),(0,t.createElement)(s.PanelRow,{className:"amrlms-block-error-message"},(0,a.__)("Preview settings are not saved.","amrlms")),(0,t.createElement)(s.TextControl,{label:(0,a.__)("Step ID","amrlms"),help:(0,a.__)("Enter a Step ID to test preview","amrlms"),value:d||"",type:"number",onChange:function(e){_(""!=e&&e<0?{preview_post_id:"0"}:{preview_post_id:e})}})));function b(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),ye)}function f(e){return b()}return(0,t.createElement)("div",h,g,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:fe,attributes:a,key:fe,EmptyResponsePlaceholder:f})):b();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const we="amrlms/al-reset-password",ve=(0,a.__)("Amr LMS Reset Password","amrlms");(0,l.registerBlockType)(we,{title:ve,description:(0,a.__)("Shows the reset password form","amrlms"),icon:"id-alt",category:"amrlms-blocks",example:{attributes:{example_show:1}},supports:{customClassName:!1},apiVersion:3,attributes:{width:{type:"string"},example_show:{type:"boolean",default:1},preview_show:{type:"boolean",default:!0},editing_post_meta:{type:"object"}},edit:function(e){const{attributes:{preview_show:l,example_show:n,width:i},setAttributes:d}=e,u=(0,r.useBlockProps)(),c=(0,t.createElement)(r.InspectorControls,{key:"controls"},(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Styling","amrlms"),initialOpen:!0},(0,t.createElement)(s.TextControl,{label:(0,a.__)("Form Width","amrlms"),help:(0,a.__)("Sets the width of the reset password form.","amrlms"),value:i||"",type:"string",onChange:e=>d({width:e})})),(0,t.createElement)(s.PanelBody,{title:(0,a.__)("Preview","amrlms"),initialOpen:!1},(0,t.createElement)(s.ToggleControl,{label:(0,a.__)("Show Preview","amrlms"),checked:!!l,onChange:e=>d({preview_show:e})})));function _(){return(0,a.sprintf)(
// translators: placeholder: block_title.
// translators: placeholder: block_title.
(0,a._x)("%s block output shown here","placeholder: block_title","amrlms"),ve)}function h(e){return _()}return(0,t.createElement)("div",u,c,(0,t.createElement)(s.Disabled,null,(0,t.useMemo)(()=>{return 1==(a=e.attributes).preview_show?(a.editing_post_meta=p(),(0,t.createElement)(o(),{block:we,attributes:a,key:we,EmptyResponsePlaceholder:h})):_();var a},[e.attributes])))},save:e=>{delete e.attributes.example_show,delete e.attributes.editing_post_meta}});const Ce=window.wp.data,Ee=window.React;var xe=e.n(Ee);const ke=(0,Ee.createContext)({});(0,l.registerBlockType)("amrlms/al-exam",{title:(0,a.sprintf)(
// translators: placeholder: Challenge Exam.
// translators: placeholder: Challenge Exam.
(0,a._x)("Amr LMS %s","placeholder: Challenge Exam","amrlms"),c("exam")),description:(0,a.sprintf)(
// translators: placeholder: Create a Challenge Exam.
// translators: placeholder: Create a Challenge Exam.
(0,a._x)("Create a %s","placeholder: Create a Challenge Exam","amrlms"),c("exam")),icon:"editor-help",category:"amrlms-blocks",supports:{html:!1},apiVersion:3,attributes:{al_version:{type:"string"}},edit:e=>{const{attributes:{al_version:a=""},setAttributes:l,clientId:s}=e,n=(0,Ce.useSelect)(e=>e("core/block-editor").getBlockOrder(s),[]),o=(0,t.useMemo)(()=>({blockOrder:n}),[s,n]);return""===a&&l({al_version:amrlms_settings.version}),(0,t.createElement)(ke.Provider,{value:o},(0,t.createElement)(r.InnerBlocks,{allowedBlocks:["amrlms/al-exam-question"],template:[["amrlms/al-exam-question",{}]],renderAppender:()=>(0,t.createElement)(r.ButtonBlockAppender,{className:"al-exam-block-appender",rootClientId:s}),templateInsertUpdatesSelection:!0}))},save:()=>(0,t.createElement)(r.InnerBlocks.Content,null)});var Te={color:void 0,size:void 0,className:void 0,style:void 0,attr:void 0},Pe=xe().createContext&&xe().createContext(Te),De=function(){return De=Object.assign||function(e){for(var t,a=1,l=arguments.length;a<l;a++)for(var r in t=arguments[a])Object.prototype.hasOwnProperty.call(t,r)&&(e[r]=t[r]);return e},De.apply(this,arguments)};function Ie(e){return e&&e.map(function(e,t){return xe().createElement(e.tag,De({key:t},e.attr),Ie(e.child))})}function Se(e){return function(t){return xe().createElement(ze,De({attr:De({},e.attr)},t),Ie(e.child))}}function ze(e){var t=function(t){var a,l=e.attr,r=e.size,s=e.title,n=function(e,t){var a={};for(var l in e)Object.prototype.hasOwnProperty.call(e,l)&&t.indexOf(l)<0&&(a[l]=e[l]);if(null!=e&&"function"==typeof Object.getOwnPropertySymbols){var r=0;for(l=Object.getOwnPropertySymbols(e);r<l.length;r++)t.indexOf(l[r])<0&&Object.prototype.propertyIsEnumerable.call(e,l[r])&&(a[l[r]]=e[l[r]])}return a}(e,["attr","size","title"]),o=r||t.size||"1em";return t.className&&(a=t.className),e.className&&(a=(a?a+" ":"")+e.className),xe().createElement("svg",De({stroke:"currentColor",fill:"currentColor",strokeWidth:"0"},t.attr,l,n,{className:a,style:De(De({color:e.color||t.color},t.style),e.style),height:o,width:o,xmlns:"http://www.w3.org/2000/svg"}),s&&xe().createElement("title",null,s),e.children)};return void 0!==Pe?xe().createElement(Pe.Consumer,null,function(e){return t(e)}):t(Te)}function Be(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{fill:"none",d:"M0 0h24v24H0z"}},{tag:"path",attr:{d:"M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"}}]})(e)}function qe(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{fill:"none",d:"M0 0h24v24H0z"}},{tag:"path",attr:{d:"M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"}}]})(e)}function Le(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{fill:"none",d:"M0 0h24v24H0V0z"}},{tag:"path",attr:{d:"M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6z"}},{tag:"path",attr:{d:"M20 2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-5.99 13c-.59 0-1.05-.47-1.05-1.05 0-.59.47-1.04 1.05-1.04.59 0 1.04.45 1.04 1.04-.01.58-.45 1.05-1.04 1.05zm2.5-6.17c-.63.93-1.23 1.21-1.56 1.81-.13.24-.18.4-.18 1.18h-1.52c0-.41-.06-1.08.26-1.65.41-.73 1.18-1.16 1.63-1.8.48-.68.21-1.94-1.14-1.94-.88 0-1.32.67-1.5 1.23l-1.37-.57C11.51 5.96 12.52 5 13.99 5c1.23 0 2.08.56 2.51 1.26.37.61.58 1.73.01 2.57z"}}]})(e)}function Oe(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{fill:"none",d:"M0 0h24v24H0z"}},{tag:"path",attr:{d:"M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"}}]})(e)}function Ue(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{fill:"none",d:"M0 0h24v24H0z"}},{tag:"path",attr:{d:"M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"}}]})(e)}function Ne(e){return Se({tag:"svg",attr:{viewBox:"0 0 1024 1024"},child:[{tag:"path",attr:{d:"M955.7 856l-416-720c-6.2-10.7-16.9-16-27.7-16s-21.6 5.3-27.7 16l-416 720C56 877.4 71.4 904 96 904h832c24.6 0 40-26.6 27.7-48zM480 416c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v184c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V416zm32 352a48.01 48.01 0 0 1 0-96 48.01 48.01 0 0 1 0 96z"}}]})(e)}const Ae=[{label:(0,a.__)("Single","amrlms"),value:"single"},{label:(0,a.__)("Multiple","amrlms"),value:"multiple"}],$e=(0,a.__)("The Question is empty.","amrlms");function Ge(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{d:"M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20Z"}}]})(e)}function Re(e){return Se({tag:"svg",attr:{viewBox:"0 0 24 24"},child:[{tag:"path",attr:{d:"M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM11.0026 16L18.0737 8.92893L16.6595 7.51472L11.0026 13.1716L8.17421 10.3431L6.75999 11.7574L11.0026 16Z"}}]})(e)}(0,l.registerBlockType)("amrlms/al-exam-question",{title:(0,a.sprintf)(
// translators: placeholder: Challenge Exam Question.
// translators: placeholder: Challenge Exam Question.
(0,a._x)("%s Question","placeholder: Challenge Exam Question","amrlms"),c("exam")),description:(0,a.sprintf)(
// translators: placeholder: Create a question for your Challenge Exam.
// translators: placeholder: Create a question for your Challenge Exam.
(0,a._x)("Create a question for your %s","placeholder: Create a question for your Challenge Exam","amrlms"),c("exam")),icon:(0,t.createElement)(Be,null),category:"amrlms-blocks",parent:["amrlms/al-exam"],supports:{html:!1},apiVersion:3,providesContext:{"amrlms/question_type":"question_type"},attributes:{question_title:{type:"string"},question_type:{type:"string"}},edit:e=>{const{attributes:{question_title:l="",question_type:n=""},setAttributes:o,clientId:i}=e,[d,u]=(0,t.useState)(!1),[p,_]=(0,t.useState)(!1),{innerBlocksClientIds:h,selectedBlockClientId:g}=(0,Ce.useSelect)(e=>({innerBlocksClientIds:e("core/block-editor").getClientIdsOfDescendants([i]),selectedBlockClientId:e("core/block-editor").getSelectedBlockClientId()})),m=h.includes(g)||g===i,{blockOrder:b}=(0,t.useContext)(ke),f=b.lastIndexOf(i)===b.length-1;!1===p&&!0===m&&_(!0),!0===p&&!1===d&&!1===m&&u(!0),""===n&&o({question_type:"single"});const y=d?"amrlms-exam-question-allow-validations":"";return(0,t.createElement)(t.Fragment,null,(0,t.createElement)(r.InspectorControls,null,(0,t.createElement)(s.PanelBody,{title:(0,a.sprintf)(
// translators: placeholder: Question type.
// translators: placeholder: Question type.
(0,a._x)("%s type","placeholder: Question type","amrlms"),c("question")),initialOpen:!0},(0,t.createElement)(s.PanelRow,null,(0,t.createElement)(s.SelectControl,{value:n,options:Ae,onChange:e=>o({question_type:e})})))),(0,t.createElement)(r.PlainText,{className:"amrlms-exam-question",value:l,placeholder:(0,a.__)("Question","amrlms"),onChange:e=>o({question_title:e})}),0===l.length&&(0,t.createElement)("div",{className:`${y} amrlms-exam-question-empty-title`},(0,t.createElement)(Ne,{fill:"red"}),(0,t.createElement)("span",null,$e)),(0,t.createElement)("div",{className:`${y} amrlms-exam-question-flexbox`},(0,t.createElement)(r.InnerBlocks,{template:[["amrlms/al-question-description",{}],["amrlms/al-question-answers-block",{}],["amrlms/al-correct-answer-message-block",{}],["amrlms/al-incorrect-answer-message-block",{}]],templateLock:"all"})),!f&&(0,t.createElement)("hr",null))},save:()=>(0,t.createElement)(r.InnerBlocks.Content,null)});const Qe=e=>{const{isMultiple:l,attributes:{answer_label:n="",answer_correct:o=!1},setAttributes:i}=e;return(0,t.createElement)(t.Fragment,null,(0,t.createElement)("span",{className:"amrlms-exam-question-answer-select"},l?o?(0,t.createElement)(Ue,null):(0,t.createElement)(Oe,null):o?(0,t.createElement)(Re,null):(0,t.createElement)(Ge,null)),(0,t.createElement)("span",{className:"amrlms-exam-question-answer-input"},(0,t.createElement)(r.RichText,{value:n,placeholder:(0,a.__)("Add Answer","amrlms"),onChange:e=>i({answer_label:e})})),(0,t.createElement)("span",{className:"amrlms-exam-question-answer-toggle"},(0,t.createElement)(s.Button,{isSmall:!0,className:"amrlms-exam-question-answer-toggle-button",variant:o?"primary":"secondary",disabled:0===n.length,onClick:()=>i({answer_correct:!o}),text:o?(0,a.__)("Correct","amrlms"):(0,a.__)("Incorrect","amrlms")})))},Me=e=>{const{type:l,attributes:r,setAttributes:n}=e,o=(0,a.__)("Answer is missing.","amrlms"),i=(0,a.__)("Required correct answer is missing.","amrlms"),d="multiple"===l,u=r.map(({answer_correct:e})=>null!=e&&e).lastIndexOf(!0);let c=0,p=!1;const _=Array.isArray(r)&&r.length>=1?[...r.filter(e=>""!==e.label).map((e,t)=>(c=!0===e.answer_correct?c+1:c,p=!0,d||t===u?{...e}:{...e,answer_correct:!1}))]:[{answer_label:"",answer_correct:!0},{answer_label:"",answer_correct:!1}];!d&&1<c&&n(_),""!==_[_.length-1].answer_label&&_.push({answer_label:"",answer_correct:!1});const h=e=>{if(e>_.length)return;const t=[..._];t.splice(e,1),n(t.filter(({answer_label:e})=>""!==e))};return(0,t.createElement)(t.Fragment,null,(0,t.createElement)("div",{className:"amrlms-exam-question-answers-list"},(0,t.createElement)("div",{className:"amrlms-exam-question-single-answer"},!p&&(0,t.createElement)("div",{className:"amrlms-exam-question-empty-answers"},(0,t.createElement)(Ne,{fill:"red"}),(0,t.createElement)("span",null,o)),p&&0===c&&(0,t.createElement)("div",{className:"amrlms-exam-question-empty-correct"},(0,t.createElement)(Ne,{fill:"red"}),(0,t.createElement)("span",null,i))),_.length&&_.map((e,a)=>(0,t.createElement)("div",{className:"amrlms-exam-question-single-answer",key:a},(0,t.createElement)("span",{className:"amrlms-exam-question-single-answer-delete"},_.length-1!==a&&(0,t.createElement)(s.Button,{isSmall:!0,onClick:()=>h(a),icon:(0,t.createElement)(qe,null)})),(0,t.createElement)(Qe,{isMultiple:d,attributes:e,setAttributes:e=>((e,t)=>{if(""===t.answer_label)h(e);else{const a=_.map(e=>!0!==t.answer_correct||d?{...e}:{...e,answer_correct:!1});a[e]={..._[e],...t},n(a.filter(({answer_label:e})=>""!==e))}})(a,e)})))))},Ve={single:e=>(0,t.createElement)(Me,e),multiple:e=>(0,t.createElement)(Me,e)},We=(0,a.sprintf)(
// translators: placeholder: Challenge Exam Question Answers.
// translators: placeholder: Challenge Exam Question Answers.
(0,a._x)("%s Question Answers","placeholder: Challenge Exam Question Answers","amrlms"),c("exam")),je=(0,a.sprintf)(
// translators: placeholder: Challenge Exam Question Answers.
// translators: placeholder: Challenge Exam Question Answers.
(0,a._x)("%s Question Answers","placeholder: Challenge Exam Question Answers","amrlms"),c("exam"));(0,l.registerBlockType)("amrlms/al-question-answers-block",{title:We,description:je,icon:(0,t.createElement)(Le,null),category:"amrlms-blocks",parent:["amrlms/al-exam-question"],usesContext:["amrlms/question_type"],attributes:{question_type:{type:"string",default:""},answers:{type:"array",default:[]}},supports:{inserter:!1,html:!1},apiVersion:3,edit:e=>{const{attributes:{answers:a},setAttributes:l,context:r,clientId:s}=e,n="amrlms/question_type"in r&&r["amrlms/question_type"]?r["amrlms/question_type"]:"single",o=Ve[n];return l({question_type:n}),(0,t.createElement)(o,{clientId:s,type:n,attributes:[...a],setAttributes:e=>l({answers:[...e]})})},save:()=>(0,t.createElement)(r.InnerBlocks.Content,null)});const Fe={icon:(0,t.createElement)(Le,null),parent:["amrlms/al-exam-question"],category:"amrlms-blocks",supports:{inserter:!1,html:!1},apiVersion:3,save:()=>(0,t.createElement)(r.InnerBlocks.Content,null)},He=["core/image","core/paragraph"],Ye=((0,l.registerBlockType)("amrlms/al-incorrect-answer-message-block",{...Fe,title:(0,a.__)("Incorrect answer message","amrlms"),description:(0,a.__)("Incorrect answer message","amrlms"),edit:()=>{const e=[["core/paragraph",{placeholder:(0,a.__)("Add a message for incorrect answer (Optional)","amrlms")}]];return(0,t.createElement)(t.Fragment,null,(0,t.createElement)("div",null,(0,a.__)("Incorrect Answer Message","amrlms")),(0,t.createElement)(r.InnerBlocks,{allowedBlocks:He,template:e,templateLock:!1}))}}),(0,l.registerBlockType)("amrlms/al-correct-answer-message-block",{...Fe,title:(0,a.__)("Correct answer message","amrlms"),description:(0,a.__)("Correct answer message","amrlms"),edit:()=>{const e=[["core/paragraph",{placeholder:(0,a.__)("Add a message for correct answer (Optional)","amrlms")}]];return(0,t.createElement)(t.Fragment,null,(0,t.createElement)("div",null,(0,a.__)("Correct Answer Message","amrlms")),(0,t.createElement)(r.InnerBlocks,{allowedBlocks:He,template:e,templateLock:!1}))}}),(0,a.__)("Question Notes","amrlms")),Ze=(0,a.sprintf)(
// translators: placeholder: Write a description for the Challenge Exam question.
// translators: placeholder: Write a description for the Challenge Exam question.
(0,a._x)("Write a description for the %s question.","placeholder: Write a description for the Challenge Exam question","amrlms"),c("exam"));(0,l.registerBlockType)("amrlms/al-question-description",{title:Ye,description:Ze,icon:(0,t.createElement)(Be,null),parent:["amrlms/al-exam-question"],category:"amrlms-blocks",supports:{inserter:!1,html:!1},apiVersion:3,edit:()=>{const e=[["core/paragraph",{placeholder:(0,a.__)("Add a Description or type '/' to choose a block (Optional)","amrlms")}]];return(0,t.createElement)(r.InnerBlocks,{templateLock:!1,template:e})},save:()=>(0,t.createElement)(r.InnerBlocks.Content,null)})})();