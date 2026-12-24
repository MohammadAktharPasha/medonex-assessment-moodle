<?php

class __Mustache_42ab612fcc61326f7882e9763f6b2906 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card-shell" data-kopere_dashboard-shell>
';
        $buffer .= $indent . '    <div class="kopere_dashboard-mobile-backdrop" data-kopere_dashboard-sidebar-backdrop></div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <aside class="kopere_dashboard-card-sidenav" id="kopere_dashboard-sidebar-nav"
';
        $buffer .= $indent . '           aria-label="';
        $value = $context->find('str');
        $buffer .= $this->section18ed043b19f44ae58ea36111f19f4ff6($context, $indent, $value);
        $buffer .= '" data-kopere_dashboard-sidebar>
';
        $buffer .= $indent . '        <div class="kopere_dashboard-card-brand">
';
        $buffer .= $indent . '            <button type="button"
';
        $buffer .= $indent . '                    class="btn btn-outline-secondary kopere_dashboard-mobile-toggle"
';
        $buffer .= $indent . '                    data-kopere_dashboard-sidebar-open
';
        $buffer .= $indent . '                    aria-controls="kopere_dashboard-sidebar-nav"
';
        $buffer .= $indent . '                    aria-expanded="false">
';
        $buffer .= $indent . '                <span class="kopere_dashboard-mobile-toggle-icon" aria-hidden="true">
';
        $buffer .= $indent . '                    <span></span>
';
        $buffer .= $indent . '                    <span></span>
';
        $buffer .= $indent . '                    <span></span>
';
        $buffer .= $indent . '                </span>
';
        $buffer .= $indent . '            </button>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <a class="kopere_dashboard-card-brandlink" href="';
        $value = $this->resolveValue($context->find('brandurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '                <!--span class="kopere_dashboard-card-brandmark">';
        $value = $this->resolveValue($context->find('brand'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</span-->
';
        $buffer .= $indent . '                <span class="kopere_dashboard-card-brandmark">
';
        $buffer .= $indent . '                    <img src="https://www.eduardokraus.com/logos/kopere_dashboard.svg" alt="Logo">
';
        $buffer .= $indent . '                </span>
';
        $buffer .= $indent . '            </a>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <button type="button"
';
        $buffer .= $indent . '                    class="btn btn-link kopere_dashboard-mobile-close"
';
        $buffer .= $indent . '                    data-kopere_dashboard-sidebar-close
';
        $buffer .= $indent . '                    aria-label="';
        $value = $context->find('str');
        $buffer .= $this->section37a4ccf8b484f7de7c7c27ddf1944919($context, $indent, $value);
        $buffer .= '">
';
        $buffer .= $indent . '                <span aria-hidden="true">&times;</span>
';
        $buffer .= $indent . '            </button>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <nav class="kopere_dashboard-card-nav">
';
        $value = $context->find('primaryitems');
        $buffer .= $this->sectionAc92beca6a2afe4b17790831db1316bc($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('groups');
        $buffer .= $this->section2e2b13ca20ef9c1c544a246c4f10f84a($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasfooteritems');
        $buffer .= $this->section111c9daa90e185f80833e889147b61cf($context, $indent, $value);
        $buffer .= $indent . '        </nav>
';
        $buffer .= $indent . '    </aside>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <main class="kopere_dashboard-card-main ">
';
        $buffer .= $indent . '        <div class="kopere_dashboard-dashboard">
';
        $buffer .= $indent . '            <div class="kopere_dashboard-toprow">
';
        $buffer .= $indent . '                <div class="kopere_dashboard-breadcrumb">
';
        $value = $context->find('breadcrumb');
        $buffer .= $this->section17c00870ddf4d86e83424d9253f3b1f6($context, $indent, $value);
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '                <div class="kopere_dashboard-toprow-left">
';
        $buffer .= $indent . '                    <h2 class="kopere_dashboard-title">';
        $value = $this->resolveValue($context->find('kopere_dashboard-title'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</h2>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <div class="kopere_dashboard-pagecontent ';
        $value = $this->resolveValue($context->find('class-pluginname'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= ' ';
        $value = $this->resolveValue($context->find('content-class'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '                ';
        $value = $this->resolveValue($context->find('content'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </main>
';
        $buffer .= $indent . '</div>';

        return $buffer;
    }

    private function section18ed043b19f44ae58ea36111f19f4ff6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'menu_navigation, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'menu_navigation, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section37a4ccf8b484f7de7c7c27ddf1944919(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'menu_close, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'menu_close, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC1dedd5a3b7767fe2a9497a5011d194c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'is-active';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'is-active';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section97d1fbc0624aed8b67a075c6f5ca5d48(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="kopere_dashboard-material-icon" aria-hidden="true">';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAc92beca6a2afe4b17790831db1316bc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <a class="kopere_dashboard-card-navitem {{#active}}is-active{{/active}}" href="{{{url}}}">
                    <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                    <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                </a>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <a class="kopere_dashboard-card-navitem ';
                $value = $context->find('active');
                $buffer .= $this->sectionC1dedd5a3b7767fe2a9497a5011d194c($context, $indent, $value);
                $buffer .= '" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    <span class="kopere_dashboard-card-navicon">';
                $value = $context->find('icon');
                $buffer .= $this->section97d1fbc0624aed8b67a075c6f5ca5d48($context, $indent, $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                    <span class="kopere_dashboard-card-navlabel">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2b5f1e78c37aeb38fa62db84f60f385d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'is-expanded';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'is-expanded';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3f69a9ab98f114951bd67e4a67e8da70(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    <a class="kopere_dashboard-card-navitem kopere_dashboard-card-navitem--child {{#active}}is-active{{/active}}"
                                       href="{{{url}}}" title="{{{description}}}">
                                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                                    </a>
                                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                    <a class="kopere_dashboard-card-navitem kopere_dashboard-card-navitem--child ';
                $value = $context->find('active');
                $buffer .= $this->sectionC1dedd5a3b7767fe2a9497a5011d194c($context, $indent, $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                       href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" title="';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                                        <span class="kopere_dashboard-card-navicon">';
                $value = $context->find('icon');
                $buffer .= $this->section97d1fbc0624aed8b67a075c6f5ca5d48($context, $indent, $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                                        <span class="kopere_dashboard-card-navlabel">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                                    </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA13d499b0348515153c145f61763f1c1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <div class="kopere_dashboard-card-navitem kopere_dashboard-card-navsummary {{#active}}is-active{{/active}} {{#expanded}}is-expanded{{/expanded}}"
                                 title="{{{description}}}">
                                <span class="kopere_dashboard-card-navicon">
                                    {{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                <a class="kopere_dashboard-card-navlink" href="{{{url}}}">{{{title}}}</a>
                                <span class="kopere_dashboard-card-navcaret" aria-hidden="true"></span>
                            </div>
                            <div class="kopere_dashboard-card-navchildren {{#expanded}}is-expanded{{/expanded}}">
                                {{#children}}
                                    <a class="kopere_dashboard-card-navitem kopere_dashboard-card-navitem--child {{#active}}is-active{{/active}}"
                                       href="{{{url}}}" title="{{{description}}}">
                                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                                    </a>
                                {{/children}}
                            </div>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <div class="kopere_dashboard-card-navitem kopere_dashboard-card-navsummary ';
                $value = $context->find('active');
                $buffer .= $this->sectionC1dedd5a3b7767fe2a9497a5011d194c($context, $indent, $value);
                $buffer .= ' ';
                $value = $context->find('expanded');
                $buffer .= $this->section2b5f1e78c37aeb38fa62db84f60f385d($context, $indent, $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                 title="';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                                <span class="kopere_dashboard-card-navicon">
';
                $buffer .= $indent . '                                    ';
                $value = $context->find('icon');
                $buffer .= $this->section97d1fbc0624aed8b67a075c6f5ca5d48($context, $indent, $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                                <a class="kopere_dashboard-card-navlink" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <span class="kopere_dashboard-card-navcaret" aria-hidden="true"></span>
';
                $buffer .= $indent . '                            </div>
';
                $buffer .= $indent . '                            <div class="kopere_dashboard-card-navchildren ';
                $value = $context->find('expanded');
                $buffer .= $this->section2b5f1e78c37aeb38fa62db84f60f385d($context, $indent, $value);
                $buffer .= '">
';
                $value = $context->find('children');
                $buffer .= $this->section3f69a9ab98f114951bd67e4a67e8da70($context, $indent, $value);
                $buffer .= $indent . '                            </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA3958760a96b62a595bc4ad2c4edfcf7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{#haschildren}}
                            <div class="kopere_dashboard-card-navitem kopere_dashboard-card-navsummary {{#active}}is-active{{/active}} {{#expanded}}is-expanded{{/expanded}}"
                                 title="{{{description}}}">
                                <span class="kopere_dashboard-card-navicon">
                                    {{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                <a class="kopere_dashboard-card-navlink" href="{{{url}}}">{{{title}}}</a>
                                <span class="kopere_dashboard-card-navcaret" aria-hidden="true"></span>
                            </div>
                            <div class="kopere_dashboard-card-navchildren {{#expanded}}is-expanded{{/expanded}}">
                                {{#children}}
                                    <a class="kopere_dashboard-card-navitem kopere_dashboard-card-navitem--child {{#active}}is-active{{/active}}"
                                       href="{{{url}}}" title="{{{description}}}">
                                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                                    </a>
                                {{/children}}
                            </div>
                        {{/haschildren}}

                        {{^haschildren}}
                            <a class="kopere_dashboard-card-navitem {{#active}}is-active{{/active}}" href="{{{url}}}"
                               title="{{{description}}}">
                                <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                            </a>
                        {{/haschildren}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('haschildren');
                $buffer .= $this->sectionA13d499b0348515153c145f61763f1c1($context, $indent, $value);
                $buffer .= $indent . '
';
                $value = $context->find('haschildren');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                            <a class="kopere_dashboard-card-navitem ';
                    $value = $context->find('active');
                    $buffer .= $this->sectionC1dedd5a3b7767fe2a9497a5011d194c($context, $indent, $value);
                    $buffer .= '" href="';
                    $value = $this->resolveValue($context->find('url'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '"
';
                    $buffer .= $indent . '                               title="';
                    $value = $this->resolveValue($context->find('description'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '">
';
                    $buffer .= $indent . '                                <span class="kopere_dashboard-card-navicon">';
                    $value = $context->find('icon');
                    $buffer .= $this->section97d1fbc0624aed8b67a075c6f5ca5d48($context, $indent, $value);
                    $buffer .= '</span>
';
                    $buffer .= $indent . '                                <span class="kopere_dashboard-card-navlabel">';
                    $value = $this->resolveValue($context->find('title'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</span>
';
                    $buffer .= $indent . '                            </a>
';
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2e2b13ca20ef9c1c544a246c4f10f84a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <div class="kopere_dashboard-card-navgroup">
                    <div class="kopere_dashboard-card-navgroup-title">{{{title}}}</div>

                    {{#items}}
                        {{#haschildren}}
                            <div class="kopere_dashboard-card-navitem kopere_dashboard-card-navsummary {{#active}}is-active{{/active}} {{#expanded}}is-expanded{{/expanded}}"
                                 title="{{{description}}}">
                                <span class="kopere_dashboard-card-navicon">
                                    {{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                <a class="kopere_dashboard-card-navlink" href="{{{url}}}">{{{title}}}</a>
                                <span class="kopere_dashboard-card-navcaret" aria-hidden="true"></span>
                            </div>
                            <div class="kopere_dashboard-card-navchildren {{#expanded}}is-expanded{{/expanded}}">
                                {{#children}}
                                    <a class="kopere_dashboard-card-navitem kopere_dashboard-card-navitem--child {{#active}}is-active{{/active}}"
                                       href="{{{url}}}" title="{{{description}}}">
                                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                                    </a>
                                {{/children}}
                            </div>
                        {{/haschildren}}

                        {{^haschildren}}
                            <a class="kopere_dashboard-card-navitem {{#active}}is-active{{/active}}" href="{{{url}}}"
                               title="{{{description}}}">
                                <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                                <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                            </a>
                        {{/haschildren}}
                    {{/items}}
                </div>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <div class="kopere_dashboard-card-navgroup">
';
                $buffer .= $indent . '                    <div class="kopere_dashboard-card-navgroup-title">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '
';
                $value = $context->find('items');
                $buffer .= $this->sectionA3958760a96b62a595bc4ad2c4edfcf7($context, $indent, $value);
                $buffer .= $indent . '                </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCb55d0064e2fc860f40052a294475534(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <a class="kopere_dashboard-card-navitem {{#active}}is-active{{/active}}" href="{{{url}}}"
                       title="{{{description}}}">
                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                    </a>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <a class="kopere_dashboard-card-navitem ';
                $value = $context->find('active');
                $buffer .= $this->sectionC1dedd5a3b7767fe2a9497a5011d194c($context, $indent, $value);
                $buffer .= '" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                       title="';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        <span class="kopere_dashboard-card-navicon">';
                $value = $context->find('icon');
                $buffer .= $this->section97d1fbc0624aed8b67a075c6f5ca5d48($context, $indent, $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                        <span class="kopere_dashboard-card-navlabel">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                    </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section111c9daa90e185f80833e889147b61cf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <hr class="my-3 mx-2">
                {{#footeritems}}
                    <a class="kopere_dashboard-card-navitem {{#active}}is-active{{/active}}" href="{{{url}}}"
                       title="{{{description}}}">
                        <span class="kopere_dashboard-card-navicon">{{#icon}}<span class="kopere_dashboard-material-icon" aria-hidden="true">{{{icon}}}</span>{{/icon}}</span>
                        <span class="kopere_dashboard-card-navlabel">{{{title}}}</span>
                    </a>
                {{/footeritems}}
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <hr class="my-3 mx-2">
';
                $value = $context->find('footeritems');
                $buffer .= $this->sectionCb55d0064e2fc860f40052a294475534($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCcf441401ac0bcaf74d6c315f68643d1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <a href="{{{url}}}">{{{label}}}</a>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <a href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBa100c2efda32a68352c901fd7523783(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <span class="kopere_dashboard-bc-sep">/</span>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <span class="kopere_dashboard-bc-sep">/</span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section17c00870ddf4d86e83424d9253f3b1f6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{#url}}
                            <a href="{{{url}}}">{{{label}}}</a>
                        {{/url}}
                        {{^url}}
                            <span class="kopere_dashboard-bc-current">{{{label}}}</span>
                        {{/url}}
                        {{#hasseparator}}
                            <span class="kopere_dashboard-bc-sep">/</span>
                        {{/hasseparator}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('url');
                $buffer .= $this->sectionCcf441401ac0bcaf74d6c315f68643d1($context, $indent, $value);
                $value = $context->find('url');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                            <span class="kopere_dashboard-bc-current">';
                    $value = $this->resolveValue($context->find('label'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</span>
';
                }
                $value = $context->find('hasseparator');
                $buffer .= $this->sectionBa100c2efda32a68352c901fd7523783($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
