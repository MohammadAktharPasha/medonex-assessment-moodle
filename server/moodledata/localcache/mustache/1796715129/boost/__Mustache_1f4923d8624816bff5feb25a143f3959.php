<?php

class __Mustache_1f4923d8624816bff5feb25a143f3959 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-pages-toolbar kopere_dashboard-card mb-3">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-pages-actions">
';
        $buffer .= $indent . '        <a class="btn btn-primary" href="';
        $value = $this->resolveValue($context->find('createpageurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->section71b998c07d942070290bf551caf04158($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '        <a class="btn btn-outline-primary" href="';
        $value = $this->resolveValue($context->find('createmenuurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->section2d92b859ef7b409e8ac0418e2cd5ee2b($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '        <a class="btn btn-outline-secondary" href="';
        $value = $this->resolveValue($context->find('settingsurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->section982d1c959e63d2bcbfc92cbd046483e3($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '        <a class="btn btn-outline-secondary" target="_blank" href="';
        $value = $this->resolveValue($context->find('publicurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->sectionD9d9ea858c156eeb2fb6a7d4d4bee208($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $this->resolveValue($context->find('flash'), $context);
        $buffer .= $indent . ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card kopere_dashboard-pages-manager">
';
        $value = $context->find('hasrows');
        $buffer .= $this->section37f6f03ad04a7fea60baa2a6d4ab1b71($context, $indent, $value);
        $value = $context->find('hasrows');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="kopere_dashboard-pages-empty">
';
            $buffer .= $indent . '            <h4>';
            $value = $context->find('str');
            $buffer .= $this->sectionC15150c81c95d8318b63825a6740de69($context, $indent, $value);
            $buffer .= '</h4>
';
            $buffer .= $indent . '            <p>';
            $value = $context->find('str');
            $buffer .= $this->sectionB7aef138ea26d91abdfd13772d4edca0($context, $indent, $value);
            $buffer .= '</p>
';
            $buffer .= $indent . '            <a class="btn btn-primary" href="';
            $value = $this->resolveValue($context->find('createmenuurl'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '">';
            $value = $context->find('str');
            $buffer .= $this->sectionB0d83946cc1f9b9354336b3be6f67d43($context, $indent, $value);
            $buffer .= '</a>
';
            $buffer .= $indent . '        </div>
';
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section71b998c07d942070290bf551caf04158(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'page_new, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'page_new, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2d92b859ef7b409e8ac0418e2cd5ee2b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            menu_new, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '            menu_new, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section982d1c959e63d2bcbfc92cbd046483e3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            settings_title, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '            settings_title, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD9d9ea858c156eeb2fb6a7d4d4bee208(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            public_pages, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '            public_pages, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8b4afbd89265a1129000fa924c92db40(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_title, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_title, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section67c9e7fd99882b1ebe198001ca36e9f2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_type, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_type, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1a9b9f71257a3cc87f030778f2f36dce(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_link, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_link, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section87a10920ded768cea4ba96fad50b0d4c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_visible, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_visible, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA77f3980f7866a364e3517676d168527(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_actions, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_actions, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section90abc59708d9f4edea27cfe3acfa4566(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    page_new_short, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                    page_new_short, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section017626d69c823bf56163f7d9f04a51d3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    menu_new_short, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                    menu_new_short, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section872e07fc1f4884d8e2b21e6ae009f91e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    edit, moodle';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                    edit, moodle';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1bb7ca6005f7a8b4fdf22015548a539c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    delete, moodle';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                    delete, moodle';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA12ddc62acc04f698b650fce86365768(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                <a class="btn btn-sm btn-outline-primary" href="{{{pagecreateurl}}}">{{#str}}
                                    page_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{menucreateurl}}}">{{#str}}
                                    menu_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-primary" href="';
                $value = $this->resolveValue($context->find('pagecreateurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section90abc59708d9f4edea27cfe3acfa4566($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-secondary" href="';
                $value = $this->resolveValue($context->find('menucreateurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section017626d69c823bf56163f7d9f04a51d3($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-secondary" href="';
                $value = $this->resolveValue($context->find('editurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section872e07fc1f4884d8e2b21e6ae009f91e($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-danger" href="';
                $value = $this->resolveValue($context->find('deleteurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section1bb7ca6005f7a8b4fdf22015548a539c($context, $indent, $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section78e4aa3a1fd6a5ae047e58c6d2897250(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'moveup, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'moveup, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6f578f9e5432f850465eedfc63990341(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'movedown, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'movedown, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section400989e74ee3c550a7f0fc5423e52785(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    view, moodle';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                    view, moodle';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3a875dfc29fc4e3479ef4206798ef3f1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                <a class="btn btn-sm btn-outline-secondary" href="{{{moveupurl}}}"
                                   title="{{#str}}moveup, local_kopere_dashboard{{/str}}">↑</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{movedownurl}}}"
                                   title="{{#str}}movedown, local_kopere_dashboard{{/str}}">↓</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{{viewurl}}}">{{#str}}
                                    view, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-secondary" href="';
                $value = $this->resolveValue($context->find('moveupurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                   title="';
                $value = $context->find('str');
                $buffer .= $this->section78e4aa3a1fd6a5ae047e58c6d2897250($context, $indent, $value);
                $buffer .= '">↑</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-secondary" href="';
                $value = $this->resolveValue($context->find('movedownurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                   title="';
                $value = $context->find('str');
                $buffer .= $this->section6f578f9e5432f850465eedfc63990341($context, $indent, $value);
                $buffer .= '">↓</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-primary" href="';
                $value = $this->resolveValue($context->find('viewurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section400989e74ee3c550a7f0fc5423e52785($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-secondary" href="';
                $value = $this->resolveValue($context->find('editurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section872e07fc1f4884d8e2b21e6ae009f91e($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                                <a class="btn btn-sm btn-outline-danger" href="';
                $value = $this->resolveValue($context->find('deleteurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section1bb7ca6005f7a8b4fdf22015548a539c($context, $indent, $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section66b85012206bd6ad7a72955fd9ca5d23(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <tr>
                        <td>
                            <div class="kopere_dashboard-pages-rowtitle" style="padding-left: {{{indent}}}px;">
                                <span class="kopere_dashboard-material-icon kopere_dashboard-pages-rowicon"
                                      aria-hidden="true">{{{icon}}}</span>
                                <span>{{{title}}}</span>
                            </div>
                        </td>
                        <td>{{{typelabel}}}</td>
                        <td><a href="{{{publicurl}}}" target="_blank">{{{link}}}</a></td>
                        <td>{{{visiblelabel}}}</td>
                        <td class="text-right kopere_dashboard-pages-table-actions">
                            {{#ismenu}}
                                <a class="btn btn-sm btn-outline-primary" href="{{{pagecreateurl}}}">{{#str}}
                                    page_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{menucreateurl}}}">{{#str}}
                                    menu_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            {{/ismenu}}
                            {{#ispage}}
                                <a class="btn btn-sm btn-outline-secondary" href="{{{moveupurl}}}"
                                   title="{{#str}}moveup, local_kopere_dashboard{{/str}}">↑</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{movedownurl}}}"
                                   title="{{#str}}movedown, local_kopere_dashboard{{/str}}">↓</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{{viewurl}}}">{{#str}}
                                    view, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            {{/ispage}}
                        </td>
                    </tr>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <tr>
';
                $buffer .= $indent . '                        <td>
';
                $buffer .= $indent . '                            <div class="kopere_dashboard-pages-rowtitle" style="padding-left: ';
                $value = $this->resolveValue($context->find('indent'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= 'px;">
';
                $buffer .= $indent . '                                <span class="kopere_dashboard-material-icon kopere_dashboard-pages-rowicon"
';
                $buffer .= $indent . '                                      aria-hidden="true">';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                                <span>';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                            </div>
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td>';
                $value = $this->resolveValue($context->find('typelabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td><a href="';
                $value = $this->resolveValue($context->find('publicurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" target="_blank">';
                $value = $this->resolveValue($context->find('link'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                        <td>';
                $value = $this->resolveValue($context->find('visiblelabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="text-right kopere_dashboard-pages-table-actions">
';
                $value = $context->find('ismenu');
                $buffer .= $this->sectionA12ddc62acc04f698b650fce86365768($context, $indent, $value);
                $value = $context->find('ispage');
                $buffer .= $this->section3a875dfc29fc4e3479ef4206798ef3f1($context, $indent, $value);
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                    </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section37f6f03ad04a7fea60baa2a6d4ab1b71(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>{{#str}}table_title, koperedashboard_pages{{/str}}</th>
                    <th>{{#str}}table_type, koperedashboard_pages{{/str}}</th>
                    <th>{{#str}}table_link, koperedashboard_pages{{/str}}</th>
                    <th>{{#str}}table_visible, koperedashboard_pages{{/str}}</th>
                    <th class="text-right">{{#str}}table_actions, koperedashboard_pages{{/str}}</th>
                </tr>
                </thead>
                <tbody>
                {{#rows}}
                    <tr>
                        <td>
                            <div class="kopere_dashboard-pages-rowtitle" style="padding-left: {{{indent}}}px;">
                                <span class="kopere_dashboard-material-icon kopere_dashboard-pages-rowicon"
                                      aria-hidden="true">{{{icon}}}</span>
                                <span>{{{title}}}</span>
                            </div>
                        </td>
                        <td>{{{typelabel}}}</td>
                        <td><a href="{{{publicurl}}}" target="_blank">{{{link}}}</a></td>
                        <td>{{{visiblelabel}}}</td>
                        <td class="text-right kopere_dashboard-pages-table-actions">
                            {{#ismenu}}
                                <a class="btn btn-sm btn-outline-primary" href="{{{pagecreateurl}}}">{{#str}}
                                    page_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{menucreateurl}}}">{{#str}}
                                    menu_new_short, koperedashboard_pages{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            {{/ismenu}}
                            {{#ispage}}
                                <a class="btn btn-sm btn-outline-secondary" href="{{{moveupurl}}}"
                                   title="{{#str}}moveup, local_kopere_dashboard{{/str}}">↑</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{movedownurl}}}"
                                   title="{{#str}}movedown, local_kopere_dashboard{{/str}}">↓</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{{viewurl}}}">{{#str}}
                                    view, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{{editurl}}}">{{#str}}
                                    edit, moodle{{/str}}</a>
                                <a class="btn btn-sm btn-outline-danger" href="{{{deleteurl}}}">{{#str}}
                                    delete, moodle{{/str}}</a>
                            {{/ispage}}
                        </td>
                    </tr>
                {{/rows}}
                </tbody>
            </table>
        </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="table-responsive">
';
                $buffer .= $indent . '            <table class="table table-hover mb-0">
';
                $buffer .= $indent . '                <thead>
';
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section8b4afbd89265a1129000fa924c92db40($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section67c9e7fd99882b1ebe198001ca36e9f2($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section1a9b9f71257a3cc87f030778f2f36dce($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section87a10920ded768cea4ba96fad50b0d4c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                    <th class="text-right">';
                $value = $context->find('str');
                $buffer .= $this->sectionA77f3980f7866a364e3517676d168527($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                </tr>
';
                $buffer .= $indent . '                </thead>
';
                $buffer .= $indent . '                <tbody>
';
                $value = $context->find('rows');
                $buffer .= $this->section66b85012206bd6ad7a72955fd9ca5d23($context, $indent, $value);
                $buffer .= $indent . '                </tbody>
';
                $buffer .= $indent . '            </table>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC15150c81c95d8318b63825a6740de69(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'empty_title, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'empty_title, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB7aef138ea26d91abdfd13772d4edca0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'empty_desc, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'empty_desc, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB0d83946cc1f9b9354336b3be6f67d43(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'menu_new, koperedashboard_pages';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'menu_new, koperedashboard_pages';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
