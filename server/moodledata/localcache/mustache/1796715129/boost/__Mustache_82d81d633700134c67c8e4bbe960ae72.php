<?php

class __Mustache_82d81d633700134c67c8e4bbe960ae72 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $value = $context->findDot('errors.0');
        $buffer .= $this->section7ac9cfa1e24bcdccea3572a9689884e1($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('mode_upload');
        $buffer .= $this->section20d781d28a2615d9b911dc5d3744c7e1($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('mode_mapping');
        $buffer .= $this->section19b3a390f2e1b03ae09e7e9671665b10($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('mode_preview');
        $buffer .= $this->sectionB512764c2ee988d788ce70f886d6b4bc($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('mode_result');
        $buffer .= $this->section01a5f8fb578e3b46b2eee190b69f6b48($context, $indent, $value);

        return $buffer;
    }

    private function sectionEe7178b64bb5d9c5956734abf2739460(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <li>{{{message}}}</li>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <li>';
                $value = $this->resolveValue($context->find('message'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7ac9cfa1e24bcdccea3572a9689884e1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <div class="alert alert-danger" role="alert" style="margin-bottom:0;">
            <ul style="margin:0; padding-left:18px;">
                {{#errors}}
                    <li>{{{message}}}</li>
                {{/errors}}
            </ul>
        </div>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <div class="alert alert-danger" role="alert" style="margin-bottom:0;">
';
                $buffer .= $indent . '            <ul style="margin:0; padding-left:18px;">
';
                $value = $context->find('errors');
                $buffer .= $this->sectionEe7178b64bb5d9c5956734abf2739460($context, $indent, $value);
                $buffer .= $indent . '            </ul>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section58bcdf97fe6a6e306b8f1f86e2828198(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <li>{{{text}}}</li>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <li>';
                $value = $this->resolveValue($context->find('text'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD6a072857de01e8acd8f77029ce82890(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'upload_csv, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'upload_csv, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section76be6c2a1d1b2ecb42faa45e077b9456(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'upload_submit, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'upload_submit, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section20d781d28a2615d9b911dc5d3744c7e1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <p>{{{intro}}}</p>

        <ul style="margin: 16px 0 0 0; padding-left: 18px;">
            {{#tips}}
                <li>{{{text}}}</li>
            {{/tips}}
        </ul>

        <form action="{{{uploadurl}}}" method="post" enctype="multipart/form-data" style="margin-top: 18px;">
            <input type="hidden" name="sesskey" value="{{{sesskey}}}">
            <div class="form-group">
                <label for="id_csvfile"><strong>{{#str}}upload_csv, koperedashboard_userimport{{/str}}</strong></label>
                <input id="id_csvfile" class="form-control" type="file" name="csvfile" accept=".csv,.txt" required>
            </div>
            <button class="btn btn-primary" type="submit" style="margin-top: 12px;">
                {{#str}}upload_submit, koperedashboard_userimport{{/str}}
            </button>
        </form>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <p>';
                $value = $this->resolveValue($context->find('intro'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</p>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <ul style="margin: 16px 0 0 0; padding-left: 18px;">
';
                $value = $context->find('tips');
                $buffer .= $this->section58bcdf97fe6a6e306b8f1f86e2828198($context, $indent, $value);
                $buffer .= $indent . '        </ul>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <form action="';
                $value = $this->resolveValue($context->find('uploadurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" method="post" enctype="multipart/form-data" style="margin-top: 18px;">
';
                $buffer .= $indent . '            <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '            <div class="form-group">
';
                $buffer .= $indent . '                <label for="id_csvfile"><strong>';
                $value = $context->find('str');
                $buffer .= $this->sectionD6a072857de01e8acd8f77029ce82890($context, $indent, $value);
                $buffer .= '</strong></label>
';
                $buffer .= $indent . '                <input id="id_csvfile" class="form-control" type="file" name="csvfile" accept=".csv,.txt" required>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '            <button class="btn btn-primary" type="submit" style="margin-top: 12px;">
';
                $buffer .= $indent . '                ';
                $value = $context->find('str');
                $buffer .= $this->section76be6c2a1d1b2ecb42faa45e077b9456($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </button>
';
                $buffer .= $indent . '        </form>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF3abe6b1397475d2616c8043533636fa(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'preview_title, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'preview_title, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0faf9723ffe9282c05fee4c606e113d3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'preview_intro, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'preview_intro, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section46d5583f9ec6a0c210eae374856d380d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'filename, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'filename, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section888cabfef21d9c67d05e1c53050bc77b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'separator, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'separator, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section13bb5cca08c1b84b49fa611ab94f1e92(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <th>{{{value}}}</th>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <th>';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</th>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section27f67cd3ba91356f34f879a171e0e764(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="text-muted">(empty)</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="text-muted">(empty)</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2f85142943ec79f9dcb79c25a939fba6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <td>
                            {{#empty}}<span class="text-muted">(empty)</span>{{/empty}}
                            {{^empty}}{{{value}}}{{/empty}}
                        </td>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <td>
';
                $buffer .= $indent . '                            ';
                $value = $context->find('empty');
                $buffer .= $this->section27f67cd3ba91356f34f879a171e0e764($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $context->find('empty');
                if (empty($value)) {
                    
                    $value = $this->resolveValue($context->find('value'), $context);
                    $buffer .= ($value === null ? '' : $value);
                }
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9d3a87aea528d01c11f78dcb07ce7938(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    {{#cells}}
                        <td>
                            {{#empty}}<span class="text-muted">(empty)</span>{{/empty}}
                            {{^empty}}{{{value}}}{{/empty}}
                        </td>
                    {{/cells}}
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $value = $context->find('cells');
                $buffer .= $this->section2f85142943ec79f9dcb79c25a939fba6($context, $indent, $value);
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEa44d0dc76264cb3623672466699057a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' *';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' *';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9e2875c627d2dbad7c957250bbb623f7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'selected';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'selected';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section75757924f63af7253c681339bc01c81a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                <option value="';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" ';
                $value = $context->find('selected');
                $buffer .= $this->section9e2875c627d2dbad7c957250bbb623f7($context, $indent, $value);
                $buffer .= '>';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</option>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8621681104a9c293dd0e7764ce73b6fe(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <div class="col-md-6" style="margin-bottom:12px;">
                        <label for="id_map_{{{name}}}"><strong>{{{label}}}</strong>{{#required}} *{{/required}}</label>
                        <select id="id_map_{{{name}}}" class="custom-select" name="map[{{{name}}}]">
                            {{#options}}
                                <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                            {{/options}}
                        </select>
                    </div>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <div class="col-md-6" style="margin-bottom:12px;">
';
                $buffer .= $indent . '                        <label for="id_map_';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"><strong>';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong>';
                $value = $context->find('required');
                $buffer .= $this->sectionEa44d0dc76264cb3623672466699057a($context, $indent, $value);
                $buffer .= '</label>
';
                $buffer .= $indent . '                        <select id="id_map_';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" class="custom-select" name="map[';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ']">
';
                $value = $context->find('options');
                $buffer .= $this->section75757924f63af7253c681339bc01c81a($context, $indent, $value);
                $buffer .= $indent . '                        </select>
';
                $buffer .= $indent . '                    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDc4063c62950e47ea4ec99c772d7d916(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'customfields, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'customfields, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF3c6713e015b43feb6dffe9fc7e4ce1a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                    <option value="';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" ';
                $value = $context->find('selected');
                $buffer .= $this->section9e2875c627d2dbad7c957250bbb623f7($context, $indent, $value);
                $buffer .= '>';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</option>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4f25d49b2723d5058ed9190ac5055ba4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <div class="col-md-6" style="margin-bottom:12px;">
                            <label for="id_custommap_{{{id}}}"><strong>{{{name}}}</strong> <span
                                    class="text-muted">({{{shortname}}})</span></label>
                            <select id="id_custommap_{{{id}}}" class="custom-select" name="custommap[{{{id}}}]">
                                {{#options}}
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                {{/options}}
                            </select>
                        </div>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <div class="col-md-6" style="margin-bottom:12px;">
';
                $buffer .= $indent . '                            <label for="id_custommap_';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"><strong>';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong> <span
';
                $buffer .= $indent . '                                    class="text-muted">(';
                $value = $this->resolveValue($context->find('shortname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ')</span></label>
';
                $buffer .= $indent . '                            <select id="id_custommap_';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" class="custom-select" name="custommap[';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ']">
';
                $value = $context->find('options');
                $buffer .= $this->sectionF3c6713e015b43feb6dffe9fc7e4ce1a($context, $indent, $value);
                $buffer .= $indent . '                            </select>
';
                $buffer .= $indent . '                        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section80f790065feccc4cef5862eb7f500296(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <hr>
                <h5>{{#str}}customfields, koperedashboard_userimport{{/str}}</h5>
                <div class="row" style="margin-top: 12px;">
                    {{#customfields}}
                        <div class="col-md-6" style="margin-bottom:12px;">
                            <label for="id_custommap_{{{id}}}"><strong>{{{name}}}</strong> <span
                                    class="text-muted">({{{shortname}}})</span></label>
                            <select id="id_custommap_{{{id}}}" class="custom-select" name="custommap[{{{id}}}]">
                                {{#options}}
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                {{/options}}
                            </select>
                        </div>
                    {{/customfields}}
                </div>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <hr>
';
                $buffer .= $indent . '                <h5>';
                $value = $context->find('str');
                $buffer .= $this->sectionDc4063c62950e47ea4ec99c772d7d916($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '                <div class="row" style="margin-top: 12px;">
';
                $value = $context->find('customfields');
                $buffer .= $this->section4f25d49b2723d5058ed9190ac5055ba4($context, $indent, $value);
                $buffer .= $indent . '                </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC122a52f3af692acd7db3d6901ba47bd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'run_preview, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'run_preview, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section19b3a390f2e1b03ae09e7e9671665b10(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:flex-start;">
            <div>
                <h5 style="margin-bottom:8px;">{{#str}}preview_title, koperedashboard_userimport{{/str}}</h5>
                <p style="margin-bottom:0;">{{#str}}preview_intro, koperedashboard_userimport{{/str}}</p>
            </div>
            <div>
                <div><strong>{{#str}}filename, koperedashboard_userimport{{/str}}:</strong> {{{filename}}}</div>
                <div><strong>{{#str}}separator, koperedashboard_userimport{{/str}}:</strong> {{{separatorlabel}}}</div>
            </div>
        </div>
    </div>

    <div class="kopere_dashboard-card" style="margin-top:16px;">
        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
            <thead>
            <tr>
                {{#headers}}
                    <th>{{{value}}}</th>
                {{/headers}}
            </tr>
            </thead>
            <tbody>
            {{#previewrows}}
                <tr>
                    {{#cells}}
                        <td>
                            {{#empty}}<span class="text-muted">(empty)</span>{{/empty}}
                            {{^empty}}{{{value}}}{{/empty}}
                        </td>
                    {{/cells}}
                </tr>
            {{/previewrows}}
            </tbody>
        </table>
    </div>

    <div class="kopere_dashboard-card" style="margin-top:16px;">
        <form action="{{{wwwroot}}}/local/kopere_dashboard/plugins/userimport/manage.php?action=preview" method="post">
            <input type="hidden" name="sesskey" value="{{{sesskey}}}">
            <input type="hidden" name="token" value="{{{token}}}">

            <h5>{{#str}}preview_title, koperedashboard_userimport{{/str}}</h5>
            <div class="row" style="margin-top: 12px;">
                {{#fields}}
                    <div class="col-md-6" style="margin-bottom:12px;">
                        <label for="id_map_{{{name}}}"><strong>{{{label}}}</strong>{{#required}} *{{/required}}</label>
                        <select id="id_map_{{{name}}}" class="custom-select" name="map[{{{name}}}]">
                            {{#options}}
                                <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                            {{/options}}
                        </select>
                    </div>
                {{/fields}}
            </div>

            {{#customfields.0}}
                <hr>
                <h5>{{#str}}customfields, koperedashboard_userimport{{/str}}</h5>
                <div class="row" style="margin-top: 12px;">
                    {{#customfields}}
                        <div class="col-md-6" style="margin-bottom:12px;">
                            <label for="id_custommap_{{{id}}}"><strong>{{{name}}}</strong> <span
                                    class="text-muted">({{{shortname}}})</span></label>
                            <select id="id_custommap_{{{id}}}" class="custom-select" name="custommap[{{{id}}}]">
                                {{#options}}
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                {{/options}}
                            </select>
                        </div>
                    {{/customfields}}
                </div>
            {{/customfields.0}}

            <button class="btn btn-primary" type="submit" style="margin-top: 12px;">
                {{#str}}run_preview, koperedashboard_userimport{{/str}}
            </button>
        </form>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:flex-start;">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h5 style="margin-bottom:8px;">';
                $value = $context->find('str');
                $buffer .= $this->sectionF3abe6b1397475d2616c8043533636fa($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '                <p style="margin-bottom:0;">';
                $value = $context->find('str');
                $buffer .= $this->section0faf9723ffe9282c05fee4c606e113d3($context, $indent, $value);
                $buffer .= '</p>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <div><strong>';
                $value = $context->find('str');
                $buffer .= $this->section46d5583f9ec6a0c210eae374856d380d($context, $indent, $value);
                $buffer .= ':</strong> ';
                $value = $this->resolveValue($context->find('filename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '                <div><strong>';
                $value = $context->find('str');
                $buffer .= $this->section888cabfef21d9c67d05e1c53050bc77b($context, $indent, $value);
                $buffer .= ':</strong> ';
                $value = $this->resolveValue($context->find('separatorlabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top:16px;">
';
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $value = $context->find('headers');
                $buffer .= $this->section13bb5cca08c1b84b49fa611ab94f1e92($context, $indent, $value);
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('previewrows');
                $buffer .= $this->section9d3a87aea528d01c11f78dcb07ce7938($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top:16px;">
';
                $buffer .= $indent . '        <form action="';
                $value = $this->resolveValue($context->find('wwwroot'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '/local/kopere_dashboard/plugins/userimport/manage.php?action=preview" method="post">
';
                $buffer .= $indent . '            <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '            <input type="hidden" name="token" value="';
                $value = $this->resolveValue($context->find('token'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '            <h5>';
                $value = $context->find('str');
                $buffer .= $this->sectionF3abe6b1397475d2616c8043533636fa($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '            <div class="row" style="margin-top: 12px;">
';
                $value = $context->find('fields');
                $buffer .= $this->section8621681104a9c293dd0e7764ce73b6fe($context, $indent, $value);
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '
';
                $value = $context->findDot('customfields.0');
                $buffer .= $this->section80f790065feccc4cef5862eb7f500296($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '            <button class="btn btn-primary" type="submit" style="margin-top: 12px;">
';
                $buffer .= $indent . '                ';
                $value = $context->find('str');
                $buffer .= $this->sectionC122a52f3af692acd7db3d6901ba47bd($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </button>
';
                $buffer .= $indent . '        </form>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section38bce0b7997cde1da23188b974c77aae(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_total, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_total, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBa285824ae6ee36b1f521ca4884e9f24(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_create, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_create, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8e938aac5d704be63bf7f11bddf8e817(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_existing, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_existing, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF2349e270f6729591379bcb6b69ee335(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_withcourse, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_withcourse, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA653eab10bbfd650e8862f15e1fdbfdc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_errors, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_errors, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section80ff73dedd9eafe9a6841ceca3764c18(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                back_mapping, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                back_mapping, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEc59c330e3d2489736071b50276216d0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    confirm_import, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                    confirm_import, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9ecd6c06ec6029b8bc31769f54ef932a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_username, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_username, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section89adf43146f7dd8cc6f340966e248730(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_firstname, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_firstname, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE247bae055d124a273cbac8ae9878c2b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_lastname, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_lastname, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAd5fa15e9e915dc56adde75b7ab793cc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_email, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_email, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9a216d699ab2b36c435b62ad9239fe95(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_course, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_course, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section728016cec4b63bab6f40fff7a0ced9ab(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_group, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_group, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5dec42509832136e4b245c98a6f6fafd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_status, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_status, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8d08128aa5cee8b9bfed39a62543777d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_message, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_message, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section51ce45ea2dc12f2f3d6393888b585ab1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{username}}}</td>
                    <td>{{{firstname}}}</td>
                    <td>{{{lastname}}}</td>
                    <td>{{{email}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{group}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{message}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('username'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('firstname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('lastname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('email'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('course'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('group'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><span class="badge text-bg-';
                $value = $this->resolveValue($context->find('statusclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('statuslabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('message'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB512764c2ee988d788ce70f886d6b4bc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px;">
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_total}}}</strong><span>{{#str}}
                summary_total, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_create}}}</strong><span>{{#str}}
                summary_create, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_existing}}}</strong><span>{{#str}}
                summary_existing, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_withcourse}}}</strong><span>{{#str}}
                summary_withcourse, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_errors}}}</strong><span>{{#str}}
                summary_errors, koperedashboard_userimport{{/str}}</span></div>
        </div>
    </div>

    <div class="kopere_dashboard-card" style="margin-top:16px;">
        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
            <a class="btn btn-secondary" href="{{{backurl}}}">{{#str}}
                back_mapping, koperedashboard_userimport{{/str}}</a>
            <form action="{{{wwwroot}}}/local/kopere_dashboard/plugins/userimport/manage.php?action=import" method="post"
                  style="margin:0;">
                <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                <input type="hidden" name="token" value="{{{token}}}">
                <input type="hidden" name="mappingjson" value="{{{mappingjson}}}">
                <button class="btn btn-primary" type="submit">{{#str}}
                    confirm_import, koperedashboard_userimport{{/str}}</button>
            </form>
        </div>

        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
            <thead>
            <tr>
                <th>{{#str}}table_username, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_firstname, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_lastname, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_email, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_course, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_group, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_status, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_message, koperedashboard_userimport{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#rows}}
                <tr>
                    <td>{{{username}}}</td>
                    <td>{{{firstname}}}</td>
                    <td>{{{lastname}}}</td>
                    <td>{{{email}}}</td>
                    <td>{{{course}}}</td>
                    <td>{{{group}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{message}}}</td>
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
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px;">
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_total'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->section38bce0b7997cde1da23188b974c77aae($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_create'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->sectionBa285824ae6ee36b1f521ca4884e9f24($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_existing'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->section8e938aac5d704be63bf7f11bddf8e817($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_withcourse'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->sectionF2349e270f6729591379bcb6b69ee335($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_errors'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->sectionA653eab10bbfd650e8862f15e1fdbfdc($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top:16px;">
';
                $buffer .= $indent . '        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
';
                $buffer .= $indent . '            <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('backurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section80ff73dedd9eafe9a6841ceca3764c18($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '            <form action="';
                $value = $this->resolveValue($context->find('wwwroot'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '/local/kopere_dashboard/plugins/userimport/manage.php?action=import" method="post"
';
                $buffer .= $indent . '                  style="margin:0;">
';
                $buffer .= $indent . '                <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <input type="hidden" name="token" value="';
                $value = $this->resolveValue($context->find('token'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <input type="hidden" name="mappingjson" value="';
                $value = $this->resolveValue($context->find('mappingjson'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <button class="btn btn-primary" type="submit">';
                $value = $context->find('str');
                $buffer .= $this->sectionEc59c330e3d2489736071b50276216d0($context, $indent, $value);
                $buffer .= '</button>
';
                $buffer .= $indent . '            </form>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section9ecd6c06ec6029b8bc31769f54ef932a($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section89adf43146f7dd8cc6f340966e248730($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE247bae055d124a273cbac8ae9878c2b($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionAd5fa15e9e915dc56adde75b7ab793cc($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section9a216d699ab2b36c435b62ad9239fe95($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section728016cec4b63bab6f40fff7a0ced9ab($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section5dec42509832136e4b245c98a6f6fafd($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section8d08128aa5cee8b9bfed39a62543777d($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('rows');
                $buffer .= $this->section51ce45ea2dc12f2f3d6393888b585ab1($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA0aabe1d9579579efa9689d8058ce8fd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_created, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_created, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8c94f9c219320365a6481370315d3766(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                summary_enrolled, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                summary_enrolled, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section22897bd5ee9081077f2e78ca3f7dda77(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                start_over, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                start_over, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section23e89a02994685308de384bcfe09274e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'table_line, koperedashboard_userimport';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'table_line, koperedashboard_userimport';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2b86a5f26d5ba2bf43d87890b47a565b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{line}}}</td>
                    <td>{{{username}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{message}}}</td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('line'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('username'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><span class="badge text-bg-';
                $value = $this->resolveValue($context->find('statusclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('statuslabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('message'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section01a5f8fb578e3b46b2eee190b69f6b48(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px;">
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_total}}}</strong><span>{{#str}}
                summary_total, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_created}}}</strong><span>{{#str}}
                summary_created, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_existing}}}</strong><span>{{#str}}
                summary_existing, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_enrolled}}}</strong><span>{{#str}}
                summary_enrolled, koperedashboard_userimport{{/str}}</span></div>
            <div class="kopere_dashboard-userimport-stat"><strong>{{{summary_errors}}}</strong><span>{{#str}}
                summary_errors, koperedashboard_userimport{{/str}}</span></div>
        </div>

        <div style="margin-top:16px;">
            <a class="btn btn-secondary" href="{{{restarturl}}}">{{#str}}
                start_over, koperedashboard_userimport{{/str}}</a>
        </div>
    </div>

    <div class="kopere_dashboard-card" style="margin-top:16px;">
        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
            <thead>
            <tr>
                <th>{{#str}}table_line, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_username, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_status, koperedashboard_userimport{{/str}}</th>
                <th>{{#str}}table_message, koperedashboard_userimport{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#rows}}
                <tr>
                    <td>{{{line}}}</td>
                    <td>{{{username}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{message}}}</td>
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
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
                $buffer .= $indent . '        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px;">
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_total'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->section38bce0b7997cde1da23188b974c77aae($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_created'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->sectionA0aabe1d9579579efa9689d8058ce8fd($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_existing'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->section8e938aac5d704be63bf7f11bddf8e817($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_enrolled'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->section8c94f9c219320365a6481370315d3766($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '            <div class="kopere_dashboard-userimport-stat"><strong>';
                $value = $this->resolveValue($context->find('summary_errors'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><span>';
                $value = $context->find('str');
                $buffer .= $this->sectionA653eab10bbfd650e8862f15e1fdbfdc($context, $indent, $value);
                $buffer .= '</span></div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <div style="margin-top:16px;">
';
                $buffer .= $indent . '            <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('restarturl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section22897bd5ee9081077f2e78ca3f7dda77($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top:16px;">
';
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table" style="margin-bottom:0;">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section23e89a02994685308de384bcfe09274e($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section9ecd6c06ec6029b8bc31769f54ef932a($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section5dec42509832136e4b245c98a6f6fafd($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section8d08128aa5cee8b9bfed39a62543777d($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('rows');
                $buffer .= $this->section2b86a5f26d5ba2bf43d87890b47a565b($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
