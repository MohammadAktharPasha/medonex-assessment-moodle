<?php

class __Mustache_028c2e6d8cc7ae0f0771c60bd2a3272e extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="mx-home" id="mx-home-';
        $value = $this->resolveValue($context->find('uniqid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '"
';
        $buffer .= $indent . '     data-str-of="';
        $value = $context->find('str');
        $buffer .= $this->section33de28f1a3aced48c2941ecc3a551648($context, $indent, $value);
        $buffer .= '"
';
        $buffer .= $indent . '     data-str-count="';
        $value = $this->resolveValue($context->find('counttext'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <header class="mx-welcome">
';
        $buffer .= $indent . '        <h1 class="mx-welcome-title">';
        $value = $this->resolveValue($context->find('welcome'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</h1>
';
        $buffer .= $indent . '        <p class="mx-welcome-sub">';
        $value = $this->resolveValue($context->find('welcomesub'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</p>
';
        $buffer .= $indent . '    </header>
';
        $buffer .= $indent . '
';
        $value = $context->find('isdashboard');
        $buffer .= $this->section7ce48ea783aaac54d0d3d227c64d29dc($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('ishome');
        $buffer .= $this->section60c4d6da1e440687598a37e07ba444be($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('iscandidate');
        $buffer .= $this->section2abfeaa891614ca1aa7d7f9c9d3d6ef1($context, $indent, $value);
        $buffer .= $indent . '</div>
';
        $value = $context->find('js');
        $buffer .= $this->sectionAb3dfd8d5585f50d27f2010c5a86fcf9($context, $indent, $value);

        return $buffer;
    }

    private function section33de28f1a3aced48c2941ecc3a551648(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'xofncourses, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'xofncourses, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section993b1ed51d314c39d1ea47b3f3668386(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <li class="mx-kpi">
            <span class="mx-tile" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
            <div class="mx-kpi-text">
                <div class="mx-kpi-label">{{label}}</div>
                <div class="mx-kpi-value">{{value}}</div>
                <div class="mx-kpi-hint">{{hint}}</div>
            </div>
        </li>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <li class="mx-kpi">
';
                $buffer .= $indent . '            <span class="mx-tile" aria-hidden="true"><i class="fa-solid ';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"></i></span>
';
                $buffer .= $indent . '            <div class="mx-kpi-text">
';
                $buffer .= $indent . '                <div class="mx-kpi-label">';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                <div class="mx-kpi-value">';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                <div class="mx-kpi-hint">';
                $value = $this->resolveValue($context->find('hint'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB40e3367ff393031c066dbaa13cdc09d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'reportsandtools, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'reportsandtools, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section411a7b544ede829c78f42c7fea2210a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <a class="btn mx-btn-outline" href="{{url}}"><i class="fa-solid {{icon}}" aria-hidden="true"></i> {{label}}</a>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <a class="btn mx-btn-outline" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"><i class="fa-solid ';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-hidden="true"></i> ';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF6d74d1f790d48663a4daccff0e008a7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <nav class="mx-quicklinks" aria-label="{{#str}}reportsandtools, theme_medonex{{/str}}">
        {{#quicklinks}}
        <a class="btn mx-btn-outline" href="{{url}}"><i class="fa-solid {{icon}}" aria-hidden="true"></i> {{label}}</a>
        {{/quicklinks}}
    </nav>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <nav class="mx-quicklinks" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->sectionB40e3367ff393031c066dbaa13cdc09d($context, $indent, $value);
                $buffer .= '">
';
                $value = $context->find('quicklinks');
                $buffer .= $this->section411a7b544ede829c78f42c7fea2210a5($context, $indent, $value);
                $buffer .= $indent . '    </nav>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE28573b755d4c5ddea9604844ee8bba1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'coursesummary, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'coursesummary, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB2412628ac5bca0bbf229785ccbf1f7d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'coursesummarysub, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'coursesummarysub, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1ccd7dd79158447b05b638a8e2abedb9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'colcourse, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'colcourse, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1f5c3e66f6cbdd86b27e653dbb188fb2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'colenrolled, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'colenrolled, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5845991f75700dc09f9a1440e7d51182(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'coltests, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'coltests, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7482630a08900fbad52740b3de7ebbff(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'colattempts, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'colattempts, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section713f443bff91cd8ea37456f83f575d97(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'colaverage, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'colaverage, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4c89aa20b50a0fb47d351fd6b2f5d5a6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'colpassrate, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'colpassrate, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2a0c378522de72bf75e0e7577540d07d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'hiddencourse, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'hiddencourse, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAe4fe9f7eedbb30a2476c6d7dca9c743(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="mx-pill is-muted">{{#str}}hiddencourse, theme_medonex{{/str}}</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="mx-pill is-muted">';
                $value = $context->find('str');
                $buffer .= $this->section2a0c378522de72bf75e0e7577540d07d($context, $indent, $value);
                $buffer .= '</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section969d292b3bbe526c2b9a1aa64e05614b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'participants, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'participants, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section158ef8837a415f0e817b6fe3a30df7e5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'grades, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'grades, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section80add43f9f7fc3e8305789c2fb5e73da(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <tr>
                        <td>
                            <a class="mx-res-test" href="{{url}}">{{name}}</a>
                            {{#hidden}}<span class="mx-pill is-muted">{{#str}}hiddencourse, theme_medonex{{/str}}</span>{{/hidden}}
                        </td>
                        <td class="mx-num">{{enrolled}}</td>
                        <td class="mx-num">{{tests}}</td>
                        <td class="mx-num">{{attempts}}</td>
                        <td class="mx-num">{{average}}</td>
                        <td class="mx-num">{{passrate}}</td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{participantsurl}}">{{#str}}participants, theme_medonex{{/str}}</a>
                            <a class="mx-open" href="{{gradesurl}}">{{#str}}grades, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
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
                $buffer .= $indent . '                            <a class="mx-res-test" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>
';
                $buffer .= $indent . '                            ';
                $value = $context->find('hidden');
                $buffer .= $this->sectionAe4fe9f7eedbb30a2476c6d7dca9c743($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td class="mx-num">';
                $value = $this->resolveValue($context->find('enrolled'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="mx-num">';
                $value = $this->resolveValue($context->find('tests'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="mx-num">';
                $value = $this->resolveValue($context->find('attempts'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="mx-num">';
                $value = $this->resolveValue($context->find('average'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="mx-num">';
                $value = $this->resolveValue($context->find('passrate'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td class="mx-res-action">
';
                $buffer .= $indent . '                            <a class="mx-open" href="';
                $value = $this->resolveValue($context->find('participantsurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section969d292b3bbe526c2b9a1aa64e05614b($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                            <a class="mx-open" href="';
                $value = $this->resolveValue($context->find('gradesurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section158ef8837a415f0e817b6fe3a30df7e5($context, $indent, $value);
                $buffer .= ' <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                    </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section35b7b76c4783232ce9a53660abd093d2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}colcourse, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colenrolled, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}coltests, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colattempts, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colaverage, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colpassrate, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}reportsandtools, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#coursestats}}
                    <tr>
                        <td>
                            <a class="mx-res-test" href="{{url}}">{{name}}</a>
                            {{#hidden}}<span class="mx-pill is-muted">{{#str}}hiddencourse, theme_medonex{{/str}}</span>{{/hidden}}
                        </td>
                        <td class="mx-num">{{enrolled}}</td>
                        <td class="mx-num">{{tests}}</td>
                        <td class="mx-num">{{attempts}}</td>
                        <td class="mx-num">{{average}}</td>
                        <td class="mx-num">{{passrate}}</td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{participantsurl}}">{{#str}}participants, theme_medonex{{/str}}</a>
                            <a class="mx-open" href="{{gradesurl}}">{{#str}}grades, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/coursestats}}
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
                
                $buffer .= $indent . '        <div class="mx-results-wrap">
';
                $buffer .= $indent . '            <table class="mx-results">
';
                $buffer .= $indent . '                <thead>
';
                $buffer .= $indent . '                    <tr>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section1ccd7dd79158447b05b638a8e2abedb9($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col" class="mx-num">';
                $value = $context->find('str');
                $buffer .= $this->section1f5c3e66f6cbdd86b27e653dbb188fb2($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col" class="mx-num">';
                $value = $context->find('str');
                $buffer .= $this->section5845991f75700dc09f9a1440e7d51182($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col" class="mx-num">';
                $value = $context->find('str');
                $buffer .= $this->section7482630a08900fbad52740b3de7ebbff($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col" class="mx-num">';
                $value = $context->find('str');
                $buffer .= $this->section713f443bff91cd8ea37456f83f575d97($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col" class="mx-num">';
                $value = $context->find('str');
                $buffer .= $this->section4c89aa20b50a0fb47d351fd6b2f5d5a6($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col"><span class="sr-only">';
                $value = $context->find('str');
                $buffer .= $this->sectionB40e3367ff393031c066dbaa13cdc09d($context, $indent, $value);
                $buffer .= '</span></th>
';
                $buffer .= $indent . '                    </tr>
';
                $buffer .= $indent . '                </thead>
';
                $buffer .= $indent . '                <tbody>
';
                $value = $context->find('coursestats');
                $buffer .= $this->section80add43f9f7fc3e8305789c2fb5e73da($context, $indent, $value);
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

    private function section64a11a292d8a70e8578a4771a5985e9f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nocourses, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nocourses, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section627a9a2945642e07d0a6959482e5889c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'latestresults, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'latestresults, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section046471951a79e4d85042f19c96f3eee0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'latestresultssub, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'latestresultssub, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4b2b2dae245f197aca925ea72b1abde0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'resultcandidate, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'resultcandidate, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section85968aa2d6deea4e3665967de22d3f5c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'resulttest, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'resulttest, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC307cfe3b4a0e954baa38090250e197c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'resultdate, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'resultdate, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCc8bef56cea0ca3a3af8d3e3dc65a968(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'resultscore, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'resultscore, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section66e7aceb131c45733b9c6f8e403419cf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'resultstatus, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'resultstatus, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section834d7ecb2db250c96df795be3058a39f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'report, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'report, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3b192ded0a54ec94719f459b6fee79d9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <div class="mx-res-score">';
                $value = $this->resolveValue($context->find('score'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: ';
                $value = $this->resolveValue($context->find('scorevalue'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '%"></div></div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section82953451d7d7e1f0efbaa966362cf2bc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'passed, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'passed, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2000ebd4a671a73db26e0661fd19973a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="mx-pill is-pass">';
                $value = $context->find('str');
                $buffer .= $this->section82953451d7d7e1f0efbaa966362cf2bc($context, $indent, $value);
                $buffer .= '</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB3d805350620c2687085f8d4c631765b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'notpassed, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'notpassed, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7eb7de7b38a7219f7f263b32cd1e2c97(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="mx-pill is-fail">';
                $value = $context->find('str');
                $buffer .= $this->sectionB3d805350620c2687085f8d4c631765b($context, $indent, $value);
                $buffer .= '</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6866995f52eb21b131c8bb95f56aa4db(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<span class="mx-res-muted">–</span>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<span class="mx-res-muted">–</span>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section721b68ab5f48db48c43fc06705de0285(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <tr>
                        <td><a class="mx-res-test" href="{{candidateurl}}">{{candidate}}</a></td>
                        <td>
                            <div>{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">–</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{url}}">{{linklabel}} <i class="fa-solid {{linkicon}}" aria-hidden="true"></i></a>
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
                $buffer .= $indent . '                        <td><a class="mx-res-test" href="';
                $value = $this->resolveValue($context->find('candidateurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('candidate'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a></td>
';
                $buffer .= $indent . '                        <td>
';
                $buffer .= $indent . '                            <div>';
                $value = $this->resolveValue($context->find('test'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                            <div class="mx-res-course">';
                $value = $this->resolveValue($context->find('course'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td class="mx-res-date">';
                $value = $this->resolveValue($context->find('date'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td>
';
                $value = $context->find('hasscore');
                $buffer .= $this->section3b192ded0a54ec94719f459b6fee79d9($context, $indent, $value);
                $buffer .= $indent . '                            ';
                $value = $context->find('hasscore');
                if (empty($value)) {
                    
                    $buffer .= '<span class="mx-res-muted">–</span>';
                }
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td>
';
                $buffer .= $indent . '                            ';
                $value = $context->find('ispassed');
                $buffer .= $this->section2000ebd4a671a73db26e0661fd19973a($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $context->find('isfailed');
                $buffer .= $this->section7eb7de7b38a7219f7f263b32cd1e2c97($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $context->find('noresult');
                $buffer .= $this->section6866995f52eb21b131c8bb95f56aa4db($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td class="mx-res-action">
';
                $buffer .= $indent . '                            <a class="mx-open" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('linklabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' <i class="fa-solid ';
                $value = $this->resolveValue($context->find('linkicon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-hidden="true"></i></a>
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                    </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD83eee0ba79d264509cbf6cf87fcf65e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resultcandidate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td><a class="mx-res-test" href="{{candidateurl}}">{{candidate}}</a></td>
                        <td>
                            <div>{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">–</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{url}}">{{linklabel}} <i class="fa-solid {{linkicon}}" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/results}}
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
                
                $buffer .= $indent . '        <div class="mx-results-wrap">
';
                $buffer .= $indent . '            <table class="mx-results">
';
                $buffer .= $indent . '                <thead>
';
                $buffer .= $indent . '                    <tr>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section4b2b2dae245f197aca925ea72b1abde0($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section85968aa2d6deea4e3665967de22d3f5c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->sectionC307cfe3b4a0e954baa38090250e197c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->sectionCc8bef56cea0ca3a3af8d3e3dc65a968($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section66e7aceb131c45733b9c6f8e403419cf($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col"><span class="sr-only">';
                $value = $context->find('str');
                $buffer .= $this->section834d7ecb2db250c96df795be3058a39f($context, $indent, $value);
                $buffer .= '</span></th>
';
                $buffer .= $indent . '                    </tr>
';
                $buffer .= $indent . '                </thead>
';
                $buffer .= $indent . '                <tbody>
';
                $value = $context->find('results');
                $buffer .= $this->section721b68ab5f48db48c43fc06705de0285($context, $indent, $value);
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

    private function section1da2c4d53893ea4cb52c35cc0b45a098(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noattemptsyet, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noattemptsyet, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section53e7d12ce648e8e97bbb09cdf24b384a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noattemptsyethelp, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noattemptsyethelp, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2e30a0a2a8ae01ff791577213ac100b2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{! ===== Admin: reports and tools ===== }}
    {{#hasquicklinks}}
    <nav class="mx-quicklinks" aria-label="{{#str}}reportsandtools, theme_medonex{{/str}}">
        {{#quicklinks}}
        <a class="btn mx-btn-outline" href="{{url}}"><i class="fa-solid {{icon}}" aria-hidden="true"></i> {{label}}</a>
        {{/quicklinks}}
    </nav>
    {{/hasquicklinks}}

    {{! ===== Admin: courses and tests ===== }}
    <section class="mx-section" aria-labelledby="mx-cs-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-cs-{{uniqid}}">{{#str}}coursesummary, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}coursesummarysub, theme_medonex{{/str}}</div>
            </div>
        </div>
        {{#hascoursestats}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}colcourse, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colenrolled, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}coltests, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colattempts, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colaverage, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colpassrate, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}reportsandtools, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#coursestats}}
                    <tr>
                        <td>
                            <a class="mx-res-test" href="{{url}}">{{name}}</a>
                            {{#hidden}}<span class="mx-pill is-muted">{{#str}}hiddencourse, theme_medonex{{/str}}</span>{{/hidden}}
                        </td>
                        <td class="mx-num">{{enrolled}}</td>
                        <td class="mx-num">{{tests}}</td>
                        <td class="mx-num">{{attempts}}</td>
                        <td class="mx-num">{{average}}</td>
                        <td class="mx-num">{{passrate}}</td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{participantsurl}}">{{#str}}participants, theme_medonex{{/str}}</a>
                            <a class="mx-open" href="{{gradesurl}}">{{#str}}grades, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/coursestats}}
                </tbody>
            </table>
        </div>
        {{/hascoursestats}}
        {{^hascoursestats}}
        <div class="mx-empty">
            <i class="fa-solid fa-book-open mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}nocourses, theme_medonex{{/str}}</div>
        </div>
        {{/hascoursestats}}
    </section>

    {{! ===== Admin: latest results from all candidates ===== }}
    <section class="mx-section" aria-labelledby="mx-lr-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-lr-{{uniqid}}">{{#str}}latestresults, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}latestresultssub, theme_medonex{{/str}}</div>
            </div>
        </div>
        {{#hasresults}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resultcandidate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td><a class="mx-res-test" href="{{candidateurl}}">{{candidate}}</a></td>
                        <td>
                            <div>{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">–</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{url}}">{{linklabel}} <i class="fa-solid {{linkicon}}" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/results}}
                </tbody>
            </table>
        </div>
        {{/hasresults}}
        {{^hasresults}}
        <div class="mx-empty">
            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}noattemptsyet, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}noattemptsyethelp, theme_medonex{{/str}}</div>
        </div>
        {{/hasresults}}
    </section>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('hasquicklinks');
                $buffer .= $this->sectionF6d74d1f790d48663a4daccff0e008a7($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <section class="mx-section" aria-labelledby="mx-cs-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-cs-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionE28573b755d4c5ddea9604844ee8bba1($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub">';
                $value = $context->find('str');
                $buffer .= $this->sectionB2412628ac5bca0bbf229785ccbf1f7d($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $value = $context->find('hascoursestats');
                $buffer .= $this->section35b7b76c4783232ce9a53660abd093d2($context, $indent, $value);
                $value = $context->find('hascoursestats');
                if (empty($value)) {
                    
                    $buffer .= $indent . '        <div class="mx-empty">
';
                    $buffer .= $indent . '            <i class="fa-solid fa-book-open mx-empty-icon" aria-hidden="true"></i>
';
                    $buffer .= $indent . '            <div class="mx-empty-title">';
                    $value = $context->find('str');
                    $buffer .= $this->section64a11a292d8a70e8578a4771a5985e9f($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '        </div>
';
                }
                $buffer .= $indent . '    </section>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    <section class="mx-section" aria-labelledby="mx-lr-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-lr-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section627a9a2945642e07d0a6959482e5889c($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub">';
                $value = $context->find('str');
                $buffer .= $this->section046471951a79e4d85042f19c96f3eee0($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $value = $context->find('hasresults');
                $buffer .= $this->sectionD83eee0ba79d264509cbf6cf87fcf65e($context, $indent, $value);
                $value = $context->find('hasresults');
                if (empty($value)) {
                    
                    $buffer .= $indent . '        <div class="mx-empty">
';
                    $buffer .= $indent . '            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
';
                    $buffer .= $indent . '            <div class="mx-empty-title">';
                    $value = $context->find('str');
                    $buffer .= $this->section1da2c4d53893ea4cb52c35cc0b45a098($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '            <div class="mx-empty-sub">';
                    $value = $context->find('str');
                    $buffer .= $this->section53e7d12ce648e8e97bbb09cdf24b384a($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '        </div>
';
                }
                $buffer .= $indent . '    </section>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section95f07194e197622c84589ad827578f36(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'myresults, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'myresults, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD9779d332e1c9fb1d5da034c09b31941(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'myresultssub, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'myresultssub, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE88d56c7ecf7ac9e5a069675d8494f6d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'viewallresults, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'viewallresults, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section78df2234a27809beb2296bd3bb128b26(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<a class="btn mx-btn-outline" href="{{myresultsurl}}">{{#str}}viewallresults, theme_medonex{{/str}}</a>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<a class="btn mx-btn-outline" href="';
                $value = $this->resolveValue($context->find('myresultsurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionE88d56c7ecf7ac9e5a069675d8494f6d($context, $indent, $value);
                $buffer .= '</a>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section10102b21bec5a30cc2f111fa39cb1a22(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'allcandidatereports, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'allcandidatereports, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section10befd5c26aeef3582bd1b6348be46b7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<a class="btn mx-btn-outline" href="{{allreportsurl}}">{{#str}}allcandidatereports, theme_medonex{{/str}}</a>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<a class="btn mx-btn-outline" href="';
                $value = $this->resolveValue($context->find('allreportsurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section10102b21bec5a30cc2f111fa39cb1a22($context, $indent, $value);
                $buffer .= '</a>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0212d5f134ac754913624a40d14a4070(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'scorehidden, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'scorehidden, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section01d7ec050418547aeb34015564e4bb0c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<a class="mx-open" href="{{url}}"><i class="fa-solid {{linkicon}}" aria-hidden="true"></i> {{linklabel}}</a>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<a class="mx-open" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"><i class="fa-solid ';
                $value = $this->resolveValue($context->find('linkicon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-hidden="true"></i> ';
                $value = $this->resolveValue($context->find('linklabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD951575de655425a1255dd38331f5aa0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <tr>
                        <td>
                            <div class="mx-res-test">{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">{{#str}}scorehidden, theme_medonex{{/str}}</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            {{#url}}<a class="mx-open" href="{{url}}"><i class="fa-solid {{linkicon}}" aria-hidden="true"></i> {{linklabel}}</a>{{/url}}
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
                $buffer .= $indent . '                            <div class="mx-res-test">';
                $value = $this->resolveValue($context->find('test'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                            <div class="mx-res-course">';
                $value = $this->resolveValue($context->find('course'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td class="mx-res-date">';
                $value = $this->resolveValue($context->find('date'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                        <td>
';
                $value = $context->find('hasscore');
                $buffer .= $this->section3b192ded0a54ec94719f459b6fee79d9($context, $indent, $value);
                $buffer .= $indent . '                            ';
                $value = $context->find('hasscore');
                if (empty($value)) {
                    
                    $buffer .= '<span class="mx-res-muted">';
                    $value = $context->find('str');
                    $buffer .= $this->section0212d5f134ac754913624a40d14a4070($context, $indent, $value);
                    $buffer .= '</span>';
                }
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td>
';
                $buffer .= $indent . '                            ';
                $value = $context->find('ispassed');
                $buffer .= $this->section2000ebd4a671a73db26e0661fd19973a($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $context->find('isfailed');
                $buffer .= $this->section7eb7de7b38a7219f7f263b32cd1e2c97($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $context->find('noresult');
                $buffer .= $this->section6866995f52eb21b131c8bb95f56aa4db($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                        <td class="mx-res-action">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('url');
                $buffer .= $this->section01d7ec050418547aeb34015564e4bb0c($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </td>
';
                $buffer .= $indent . '                    </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB04620cae7b50a1f8488404dde5ba513(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td>
                            <div class="mx-res-test">{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">{{#str}}scorehidden, theme_medonex{{/str}}</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            {{#url}}<a class="mx-open" href="{{url}}"><i class="fa-solid {{linkicon}}" aria-hidden="true"></i> {{linklabel}}</a>{{/url}}
                        </td>
                    </tr>
                    {{/results}}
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
                
                $buffer .= $indent . '        <div class="mx-results-wrap">
';
                $buffer .= $indent . '            <table class="mx-results">
';
                $buffer .= $indent . '                <thead>
';
                $buffer .= $indent . '                    <tr>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section85968aa2d6deea4e3665967de22d3f5c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->sectionC307cfe3b4a0e954baa38090250e197c($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->sectionCc8bef56cea0ca3a3af8d3e3dc65a968($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col">';
                $value = $context->find('str');
                $buffer .= $this->section66e7aceb131c45733b9c6f8e403419cf($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                        <th scope="col"><span class="sr-only">';
                $value = $context->find('str');
                $buffer .= $this->section834d7ecb2db250c96df795be3058a39f($context, $indent, $value);
                $buffer .= '</span></th>
';
                $buffer .= $indent . '                    </tr>
';
                $buffer .= $indent . '                </thead>
';
                $buffer .= $indent . '                <tbody>
';
                $value = $context->find('results');
                $buffer .= $this->sectionD951575de655425a1255dd38331f5aa0($context, $indent, $value);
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

    private function section8d2f626c7551024a8389fa9625c698c9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noresults, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noresults, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section486c6c8066267e708441369bf067d5f4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noresultshelp, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noresultshelp, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAceb75337e19ce01785c22cb23f7b5b4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'courseprogress, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'courseprogress, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section695849e52c699fbcbe0b47457880d8b2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'courseprogresssub, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'courseprogresssub, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFf6a3a13c1ff98520e4da18ffc9ebfd6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <div class="progress mx-prow-bar" role="progressbar" aria-label="{{progresslabel}}"
                     aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{progress}}%"></div>
                </div>
                <div class="mx-prow-text">{{progresstext}}</div>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <div class="progress mx-prow-bar" role="progressbar" aria-label="';
                $value = $this->resolveValue($context->find('progresslabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"
';
                $buffer .= $indent . '                     aria-valuenow="';
                $value = $this->resolveValue($context->find('progress'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-valuemin="0" aria-valuemax="100">
';
                $buffer .= $indent . '                    <div class="progress-bar" style="width: ';
                $value = $this->resolveValue($context->find('progress'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '%"></div>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '                <div class="mx-prow-text">';
                $value = $this->resolveValue($context->find('progresstext'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section736051fc112512c0f95b6c1eb03de0f2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'progressnottracked, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'progressnottracked, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section216d553792dc67a4463717c14ef8dad0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <li class="mx-prow">
                <a class="mx-prow-name" href="{{url}}">{{name}}</a>
                {{#hasprogress}}
                <div class="progress mx-prow-bar" role="progressbar" aria-label="{{progresslabel}}"
                     aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{progress}}%"></div>
                </div>
                <div class="mx-prow-text">{{progresstext}}</div>
                {{/hasprogress}}
                {{^hasprogress}}
                <div class="mx-prow-bar"></div>
                <div class="mx-prow-text mx-res-muted">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                {{/hasprogress}}
            </li>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <li class="mx-prow">
';
                $buffer .= $indent . '                <a class="mx-prow-name" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>
';
                $value = $context->find('hasprogress');
                $buffer .= $this->sectionFf6a3a13c1ff98520e4da18ffc9ebfd6($context, $indent, $value);
                $value = $context->find('hasprogress');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                <div class="mx-prow-bar"></div>
';
                    $buffer .= $indent . '                <div class="mx-prow-text mx-res-muted">';
                    $value = $context->find('str');
                    $buffer .= $this->section736051fc112512c0f95b6c1eb03de0f2($context, $indent, $value);
                    $buffer .= '</div>
';
                }
                $buffer .= $indent . '            </li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1573a69cf9060ec78a63261397045a3c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <section class="mx-section" aria-labelledby="mx-cp-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-cp-{{uniqid}}">{{#str}}courseprogress, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}courseprogresssub, theme_medonex{{/str}}</div>
            </div>
        </div>
        <ul class="mx-progresslist">
            {{#progressrows}}
            <li class="mx-prow">
                <a class="mx-prow-name" href="{{url}}">{{name}}</a>
                {{#hasprogress}}
                <div class="progress mx-prow-bar" role="progressbar" aria-label="{{progresslabel}}"
                     aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{progress}}%"></div>
                </div>
                <div class="mx-prow-text">{{progresstext}}</div>
                {{/hasprogress}}
                {{^hasprogress}}
                <div class="mx-prow-bar"></div>
                <div class="mx-prow-text mx-res-muted">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                {{/hasprogress}}
            </li>
            {{/progressrows}}
        </ul>
    </section>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <section class="mx-section" aria-labelledby="mx-cp-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-cp-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionAceb75337e19ce01785c22cb23f7b5b4($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub">';
                $value = $context->find('str');
                $buffer .= $this->section695849e52c699fbcbe0b47457880d8b2($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '        <ul class="mx-progresslist">
';
                $value = $context->find('progressrows');
                $buffer .= $this->section216d553792dc67a4463717c14ef8dad0($context, $indent, $value);
                $buffer .= $indent . '        </ul>
';
                $buffer .= $indent . '    </section>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6061b246243e18bcee84859492e7a37d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{! ===== My test results ===== }}
    <section class="mx-section" aria-labelledby="mx-tr-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-tr-{{uniqid}}">{{#str}}myresults, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}myresultssub, theme_medonex{{/str}}</div>
            </div>
            <div class="mx-section-actions">
                {{#myresultsurl}}<a class="btn mx-btn-outline" href="{{myresultsurl}}">{{#str}}viewallresults, theme_medonex{{/str}}</a>{{/myresultsurl}}
                {{#allreportsurl}}<a class="btn mx-btn-outline" href="{{allreportsurl}}">{{#str}}allcandidatereports, theme_medonex{{/str}}</a>{{/allreportsurl}}
            </div>
        </div>
        {{#hasresults}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td>
                            <div class="mx-res-test">{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">{{#str}}scorehidden, theme_medonex{{/str}}</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            {{#url}}<a class="mx-open" href="{{url}}"><i class="fa-solid {{linkicon}}" aria-hidden="true"></i> {{linklabel}}</a>{{/url}}
                        </td>
                    </tr>
                    {{/results}}
                </tbody>
            </table>
        </div>
        {{/hasresults}}
        {{^hasresults}}
        <div class="mx-empty">
            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}noresults, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}noresultshelp, theme_medonex{{/str}}</div>
        </div>
        {{/hasresults}}
    </section>

    {{! ===== Course progress ===== }}
    {{#hasprogressrows}}
    <section class="mx-section" aria-labelledby="mx-cp-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-cp-{{uniqid}}">{{#str}}courseprogress, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}courseprogresssub, theme_medonex{{/str}}</div>
            </div>
        </div>
        <ul class="mx-progresslist">
            {{#progressrows}}
            <li class="mx-prow">
                <a class="mx-prow-name" href="{{url}}">{{name}}</a>
                {{#hasprogress}}
                <div class="progress mx-prow-bar" role="progressbar" aria-label="{{progresslabel}}"
                     aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{progress}}%"></div>
                </div>
                <div class="mx-prow-text">{{progresstext}}</div>
                {{/hasprogress}}
                {{^hasprogress}}
                <div class="mx-prow-bar"></div>
                <div class="mx-prow-text mx-res-muted">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                {{/hasprogress}}
            </li>
            {{/progressrows}}
        </ul>
    </section>
    {{/hasprogressrows}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <section class="mx-section" aria-labelledby="mx-tr-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-tr-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section95f07194e197622c84589ad827578f36($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub">';
                $value = $context->find('str');
                $buffer .= $this->sectionD9779d332e1c9fb1d5da034c09b31941($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '            <div class="mx-section-actions">
';
                $buffer .= $indent . '                ';
                $value = $context->find('myresultsurl');
                $buffer .= $this->section78df2234a27809beb2296bd3bb128b26($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                ';
                $value = $context->find('allreportsurl');
                $buffer .= $this->section10befd5c26aeef3582bd1b6348be46b7($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $value = $context->find('hasresults');
                $buffer .= $this->sectionB04620cae7b50a1f8488404dde5ba513($context, $indent, $value);
                $value = $context->find('hasresults');
                if (empty($value)) {
                    
                    $buffer .= $indent . '        <div class="mx-empty">
';
                    $buffer .= $indent . '            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
';
                    $buffer .= $indent . '            <div class="mx-empty-title">';
                    $value = $context->find('str');
                    $buffer .= $this->section8d2f626c7551024a8389fa9625c698c9($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '            <div class="mx-empty-sub">';
                    $value = $context->find('str');
                    $buffer .= $this->section486c6c8066267e708441369bf067d5f4($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '        </div>
';
                }
                $buffer .= $indent . '    </section>
';
                $buffer .= $indent . '
';
                $value = $context->find('hasprogressrows');
                $buffer .= $this->section1573a69cf9060ec78a63261397045a3c($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7ce48ea783aaac54d0d3d227c64d29dc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{! ===== My numbers ===== }}
    <ul class="mx-kpis">
        {{#kpis}}
        <li class="mx-kpi">
            <span class="mx-tile" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
            <div class="mx-kpi-text">
                <div class="mx-kpi-label">{{label}}</div>
                <div class="mx-kpi-value">{{value}}</div>
                <div class="mx-kpi-hint">{{hint}}</div>
            </div>
        </li>
        {{/kpis}}
    </ul>

    {{#isadmin}}
    {{! ===== Admin: reports and tools ===== }}
    {{#hasquicklinks}}
    <nav class="mx-quicklinks" aria-label="{{#str}}reportsandtools, theme_medonex{{/str}}">
        {{#quicklinks}}
        <a class="btn mx-btn-outline" href="{{url}}"><i class="fa-solid {{icon}}" aria-hidden="true"></i> {{label}}</a>
        {{/quicklinks}}
    </nav>
    {{/hasquicklinks}}

    {{! ===== Admin: courses and tests ===== }}
    <section class="mx-section" aria-labelledby="mx-cs-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-cs-{{uniqid}}">{{#str}}coursesummary, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}coursesummarysub, theme_medonex{{/str}}</div>
            </div>
        </div>
        {{#hascoursestats}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}colcourse, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colenrolled, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}coltests, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colattempts, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colaverage, theme_medonex{{/str}}</th>
                        <th scope="col" class="mx-num">{{#str}}colpassrate, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}reportsandtools, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#coursestats}}
                    <tr>
                        <td>
                            <a class="mx-res-test" href="{{url}}">{{name}}</a>
                            {{#hidden}}<span class="mx-pill is-muted">{{#str}}hiddencourse, theme_medonex{{/str}}</span>{{/hidden}}
                        </td>
                        <td class="mx-num">{{enrolled}}</td>
                        <td class="mx-num">{{tests}}</td>
                        <td class="mx-num">{{attempts}}</td>
                        <td class="mx-num">{{average}}</td>
                        <td class="mx-num">{{passrate}}</td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{participantsurl}}">{{#str}}participants, theme_medonex{{/str}}</a>
                            <a class="mx-open" href="{{gradesurl}}">{{#str}}grades, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/coursestats}}
                </tbody>
            </table>
        </div>
        {{/hascoursestats}}
        {{^hascoursestats}}
        <div class="mx-empty">
            <i class="fa-solid fa-book-open mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}nocourses, theme_medonex{{/str}}</div>
        </div>
        {{/hascoursestats}}
    </section>

    {{! ===== Admin: latest results from all candidates ===== }}
    <section class="mx-section" aria-labelledby="mx-lr-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-lr-{{uniqid}}">{{#str}}latestresults, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}latestresultssub, theme_medonex{{/str}}</div>
            </div>
        </div>
        {{#hasresults}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resultcandidate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td><a class="mx-res-test" href="{{candidateurl}}">{{candidate}}</a></td>
                        <td>
                            <div>{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">–</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            <a class="mx-open" href="{{url}}">{{linklabel}} <i class="fa-solid {{linkicon}}" aria-hidden="true"></i></a>
                        </td>
                    </tr>
                    {{/results}}
                </tbody>
            </table>
        </div>
        {{/hasresults}}
        {{^hasresults}}
        <div class="mx-empty">
            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}noattemptsyet, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}noattemptsyethelp, theme_medonex{{/str}}</div>
        </div>
        {{/hasresults}}
    </section>
    {{/isadmin}}

    {{#iscandidate}}
    {{! ===== My test results ===== }}
    <section class="mx-section" aria-labelledby="mx-tr-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-tr-{{uniqid}}">{{#str}}myresults, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}myresultssub, theme_medonex{{/str}}</div>
            </div>
            <div class="mx-section-actions">
                {{#myresultsurl}}<a class="btn mx-btn-outline" href="{{myresultsurl}}">{{#str}}viewallresults, theme_medonex{{/str}}</a>{{/myresultsurl}}
                {{#allreportsurl}}<a class="btn mx-btn-outline" href="{{allreportsurl}}">{{#str}}allcandidatereports, theme_medonex{{/str}}</a>{{/allreportsurl}}
            </div>
        </div>
        {{#hasresults}}
        <div class="mx-results-wrap">
            <table class="mx-results">
                <thead>
                    <tr>
                        <th scope="col">{{#str}}resulttest, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultdate, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultscore, theme_medonex{{/str}}</th>
                        <th scope="col">{{#str}}resultstatus, theme_medonex{{/str}}</th>
                        <th scope="col"><span class="sr-only">{{#str}}report, theme_medonex{{/str}}</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{#results}}
                    <tr>
                        <td>
                            <div class="mx-res-test">{{test}}</div>
                            <div class="mx-res-course">{{course}}</div>
                        </td>
                        <td class="mx-res-date">{{date}}</td>
                        <td>
                            {{#hasscore}}
                            <div class="mx-res-score">{{score}}</div>
                            <div class="progress mx-res-bar" aria-hidden="true"><div class="progress-bar" style="width: {{scorevalue}}%"></div></div>
                            {{/hasscore}}
                            {{^hasscore}}<span class="mx-res-muted">{{#str}}scorehidden, theme_medonex{{/str}}</span>{{/hasscore}}
                        </td>
                        <td>
                            {{#ispassed}}<span class="mx-pill is-pass">{{#str}}passed, theme_medonex{{/str}}</span>{{/ispassed}}
                            {{#isfailed}}<span class="mx-pill is-fail">{{#str}}notpassed, theme_medonex{{/str}}</span>{{/isfailed}}
                            {{#noresult}}<span class="mx-res-muted">–</span>{{/noresult}}
                        </td>
                        <td class="mx-res-action">
                            {{#url}}<a class="mx-open" href="{{url}}"><i class="fa-solid {{linkicon}}" aria-hidden="true"></i> {{linklabel}}</a>{{/url}}
                        </td>
                    </tr>
                    {{/results}}
                </tbody>
            </table>
        </div>
        {{/hasresults}}
        {{^hasresults}}
        <div class="mx-empty">
            <i class="fa-solid fa-clipboard-list mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}noresults, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}noresultshelp, theme_medonex{{/str}}</div>
        </div>
        {{/hasresults}}
    </section>

    {{! ===== Course progress ===== }}
    {{#hasprogressrows}}
    <section class="mx-section" aria-labelledby="mx-cp-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-cp-{{uniqid}}">{{#str}}courseprogress, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}courseprogresssub, theme_medonex{{/str}}</div>
            </div>
        </div>
        <ul class="mx-progresslist">
            {{#progressrows}}
            <li class="mx-prow">
                <a class="mx-prow-name" href="{{url}}">{{name}}</a>
                {{#hasprogress}}
                <div class="progress mx-prow-bar" role="progressbar" aria-label="{{progresslabel}}"
                     aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{progress}}%"></div>
                </div>
                <div class="mx-prow-text">{{progresstext}}</div>
                {{/hasprogress}}
                {{^hasprogress}}
                <div class="mx-prow-bar"></div>
                <div class="mx-prow-text mx-res-muted">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                {{/hasprogress}}
            </li>
            {{/progressrows}}
        </ul>
    </section>
    {{/hasprogressrows}}
    {{/iscandidate}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <ul class="mx-kpis">
';
                $value = $context->find('kpis');
                $buffer .= $this->section993b1ed51d314c39d1ea47b3f3668386($context, $indent, $value);
                $buffer .= $indent . '    </ul>
';
                $buffer .= $indent . '
';
                $value = $context->find('isadmin');
                $buffer .= $this->section2e30a0a2a8ae01ff791577213ac100b2($context, $indent, $value);
                $buffer .= $indent . '
';
                $value = $context->find('iscandidate');
                $buffer .= $this->section6061b246243e18bcee84859492e7a37d($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section91ef901ec1a279ddd340dfdf406b4038(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'courseoverview, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'courseoverview, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD934db59f1ea81dea2ef7db3068d91b3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'managecourses, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'managecourses, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE00f3ccd0a69ac64c8432cc9fdd67dd1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'createcourse, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'createcourse, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section64dbc02b4a56f2d8d1b893ca5d5d62b9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <a class="btn btn-primary" href="{{createurl}}"><i class="fa-solid fa-plus" aria-hidden="true"></i> {{#str}}createcourse, theme_medonex{{/str}}</a>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <a class="btn btn-primary" href="';
                $value = $this->resolveValue($context->find('createurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"><i class="fa-solid fa-plus" aria-hidden="true"></i> ';
                $value = $context->find('str');
                $buffer .= $this->sectionE00f3ccd0a69ac64c8432cc9fdd67dd1($context, $indent, $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0fef4029c05429ce3b98be712a2ee533(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <div class="mx-section-actions">
                <a class="btn mx-btn-outline" href="{{manageurl}}">{{#str}}managecourses, theme_medonex{{/str}}</a>
                {{#cancreate}}
                <a class="btn btn-primary" href="{{createurl}}"><i class="fa-solid fa-plus" aria-hidden="true"></i> {{#str}}createcourse, theme_medonex{{/str}}</a>
                {{/cancreate}}
            </div>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <div class="mx-section-actions">
';
                $buffer .= $indent . '                <a class="btn mx-btn-outline" href="';
                $value = $this->resolveValue($context->find('manageurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionD934db59f1ea81dea2ef7db3068d91b3($context, $indent, $value);
                $buffer .= '</a>
';
                $value = $context->find('cancreate');
                $buffer .= $this->section64dbc02b4a56f2d8d1b893ca5d5d62b9($context, $indent, $value);
                $buffer .= $indent . '            </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0bce565881b5e97eef1474f8e09e137d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'searchcourses, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'searchcourses, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2ee0f304447c6dfd5faf518c57e2cf81(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'category, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'category, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC5b4228767268a1eec9d2cf047106410(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'allcategories, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'allcategories, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section01bcc9c32b571afdcbb7d6b5968db0a8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<option value="{{id}}">{{name}}</option>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<option value="';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</option>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section45b490e8bba8f76e63a4c653167f4e76(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <select class="custom-select mx-select" data-region="mx-category" aria-label="{{#str}}category, theme_medonex{{/str}}">
                <option value="">{{#str}}allcategories, theme_medonex{{/str}}</option>
                {{#categories}}<option value="{{id}}">{{name}}</option>{{/categories}}
            </select>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <select class="custom-select mx-select" data-region="mx-category" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section2ee0f304447c6dfd5faf518c57e2cf81($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <option value="">';
                $value = $context->find('str');
                $buffer .= $this->sectionC5b4228767268a1eec9d2cf047106410($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '                ';
                $value = $context->find('categories');
                $buffer .= $this->section01bcc9c32b571afdcbb7d6b5968db0a8($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </select>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE8a114d290f04b88963b9d9fb872b465(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'sortcourses, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'sortcourses, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEba0b715b831eb399a66d100f274085a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'sortnameaz, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'sortnameaz, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section22ca30fb0599343ea7429e7cd2db24ef(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'sortnameza, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'sortnameza, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section727b4ada572f36840f4dfe27b48e86ca(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'sortprogress, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'sortprogress, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6553608542b74d45baf2a877717c09f5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'courselayout, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'courselayout, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section71df7707b316a57a7c6fad252b93520f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'cardview, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'cardview, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section42fd78db611fbdfa22199359c74b64be(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'listview, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'listview, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section269ed86c1fe72daaa55b65493a9dfccb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' is-hidden-course';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' is-hidden-course';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC7e26c458cd6e0006f8607b61d21271e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<a class="dropdown-item" href="{{url}}">{{label}}</a>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<a class="dropdown-item" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section03fdc6f912c2ec79ba85fada7becf7c9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <div class="mx-menu dropdown">
                        <button type="button" class="mx-kebab" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false" aria-label="{{actionslabel}}">
                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            {{#menu}}<a class="dropdown-item" href="{{url}}">{{label}}</a>{{/menu}}
                        </div>
                    </div>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <div class="mx-menu dropdown">
';
                $buffer .= $indent . '                        <button type="button" class="mx-kebab" data-toggle="dropdown" aria-haspopup="true"
';
                $buffer .= $indent . '                                aria-expanded="false" aria-label="';
                $value = $this->resolveValue($context->find('actionslabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
';
                $buffer .= $indent . '                        </button>
';
                $buffer .= $indent . '                        <div class="dropdown-menu dropdown-menu-right">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('menu');
                $buffer .= $this->sectionC7e26c458cd6e0006f8607b61d21271e($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '                    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7893ca01f1a253c16982fa564c0f04fe(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<div class="mx-course-cat">{{category}}</div>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<div class="mx-course-cat">';
                $value = $this->resolveValue($context->find('category'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section192d74bbb793820a11fee52422f67d5a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section39b087cef6e3e073662448a900cbe96d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <div class="progress" role="progressbar" aria-label="{{progresslabel}}"
                             aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{progress}}%"></div>
                        </div>
                        <div class="mx-progress-text">
                            {{#complete}}<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>{{/complete}}
                            {{progresstext}}
                        </div>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <div class="progress" role="progressbar" aria-label="';
                $value = $this->resolveValue($context->find('progresslabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"
';
                $buffer .= $indent . '                             aria-valuenow="';
                $value = $this->resolveValue($context->find('progress'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-valuemin="0" aria-valuemax="100">
';
                $buffer .= $indent . '                            <div class="progress-bar" style="width: ';
                $value = $this->resolveValue($context->find('progress'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '%"></div>
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '                        <div class="mx-progress-text">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('complete');
                $buffer .= $this->section192d74bbb793820a11fee52422f67d5a($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            ';
                $value = $this->resolveValue($context->find('progresstext'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '
';
                $buffer .= $indent . '                        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF784601befe2339756d8be0d6f007776(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'opencourse, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'opencourse, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section027a0997ac63e3818ea97c57269d28ad(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <li class="mx-course-item" data-name="{{searchname}}" data-category="{{categoryid}}"
                data-progress="{{progress}}" data-sortname="{{name}}">
                <article class="mx-course{{#hidden}} is-hidden-course{{/hidden}}">
                    <span class="mx-tile" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
                    {{#hasmenu}}
                    <div class="mx-menu dropdown">
                        <button type="button" class="mx-kebab" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false" aria-label="{{actionslabel}}">
                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            {{#menu}}<a class="dropdown-item" href="{{url}}">{{label}}</a>{{/menu}}
                        </div>
                    </div>
                    {{/hasmenu}}
                    <div class="mx-course-text">
                        <h3 class="mx-course-title">{{name}}</h3>
                        {{#showcategories}}<div class="mx-course-cat">{{category}}</div>{{/showcategories}}
                    </div>
                    <div class="mx-course-progress">
                        {{#hasprogress}}
                        <div class="progress" role="progressbar" aria-label="{{progresslabel}}"
                             aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{progress}}%"></div>
                        </div>
                        <div class="mx-progress-text">
                            {{#complete}}<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>{{/complete}}
                            {{progresstext}}
                        </div>
                        {{/hasprogress}}
                        {{^hasprogress}}
                        <div class="mx-progress-none">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                        {{/hasprogress}}
                    </div>
                    <div class="mx-course-foot">
                        <a class="mx-open" href="{{url}}" aria-label="{{openlabel}}">
                            {{#str}}opencourse, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </li>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <li class="mx-course-item" data-name="';
                $value = $this->resolveValue($context->find('searchname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" data-category="';
                $value = $this->resolveValue($context->find('categoryid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"
';
                $buffer .= $indent . '                data-progress="';
                $value = $this->resolveValue($context->find('progress'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" data-sortname="';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                <article class="mx-course';
                $value = $context->find('hidden');
                $buffer .= $this->section269ed86c1fe72daaa55b65493a9dfccb($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    <span class="mx-tile" aria-hidden="true"><i class="fa-solid ';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"></i></span>
';
                $value = $context->find('hasmenu');
                $buffer .= $this->section03fdc6f912c2ec79ba85fada7becf7c9($context, $indent, $value);
                $buffer .= $indent . '                    <div class="mx-course-text">
';
                $buffer .= $indent . '                        <h3 class="mx-course-title">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</h3>
';
                $buffer .= $indent . '                        ';
                $value = $context->find('showcategories');
                $buffer .= $this->section7893ca01f1a253c16982fa564c0f04fe($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                    <div class="mx-course-progress">
';
                $value = $context->find('hasprogress');
                $buffer .= $this->section39b087cef6e3e073662448a900cbe96d($context, $indent, $value);
                $value = $context->find('hasprogress');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        <div class="mx-progress-none">';
                    $value = $context->find('str');
                    $buffer .= $this->section736051fc112512c0f95b6c1eb03de0f2($context, $indent, $value);
                    $buffer .= '</div>
';
                }
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                    <div class="mx-course-foot">
';
                $buffer .= $indent . '                        <a class="mx-open" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" aria-label="';
                $value = $this->resolveValue($context->find('openlabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->sectionF784601befe2339756d8be0d6f007776($context, $indent, $value);
                $buffer .= ' <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
';
                $buffer .= $indent . '                        </a>
';
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                </article>
';
                $buffer .= $indent . '            </li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC10f7b86c9834870045e2bbdb5953913(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nocoursesmatch, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nocoursesmatch, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section43f70d7862c6f307c95bc1e09847e27a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nocoursesmatchhelp, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nocoursesmatchhelp, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section13c554811b07bb26e0c3c1f227b8bd1d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'clearfilters, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'clearfilters, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD05b15baa4470bc4a5a61b964b3f511b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="mx-filters">
            <div class="mx-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" class="form-control" data-region="mx-search"
                       placeholder="{{#str}}searchcourses, theme_medonex{{/str}}"
                       aria-label="{{#str}}searchcourses, theme_medonex{{/str}}">
            </div>
{{#showcategories}}
            <select class="custom-select mx-select" data-region="mx-category" aria-label="{{#str}}category, theme_medonex{{/str}}">
                <option value="">{{#str}}allcategories, theme_medonex{{/str}}</option>
                {{#categories}}<option value="{{id}}">{{name}}</option>{{/categories}}
            </select>
            {{/showcategories}}
            {{^showcategories}}<input type="hidden" data-region="mx-category" value="">{{/showcategories}}
            <select class="custom-select mx-select" data-region="mx-sort" aria-label="{{#str}}sortcourses, theme_medonex{{/str}}">
                <option value="az">{{#str}}sortnameaz, theme_medonex{{/str}}</option>
                <option value="za">{{#str}}sortnameza, theme_medonex{{/str}}</option>
                <option value="progress">{{#str}}sortprogress, theme_medonex{{/str}}</option>
            </select>
            <div class="mx-viewtoggle" role="group" aria-label="{{#str}}courselayout, theme_medonex{{/str}}">
                <button type="button" class="mx-viewbtn is-active" data-view="card" aria-pressed="true"
                        title="{{#str}}cardview, theme_medonex{{/str}}" aria-label="{{#str}}cardview, theme_medonex{{/str}}">
                    <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></button>
                <button type="button" class="mx-viewbtn" data-view="list" aria-pressed="false"
                        title="{{#str}}listview, theme_medonex{{/str}}" aria-label="{{#str}}listview, theme_medonex{{/str}}">
                    <i class="fa-solid fa-list" aria-hidden="true"></i></button>
            </div>
        </div>

        <ul class="mx-courses" data-region="mx-courses">
            {{#courses}}
            <li class="mx-course-item" data-name="{{searchname}}" data-category="{{categoryid}}"
                data-progress="{{progress}}" data-sortname="{{name}}">
                <article class="mx-course{{#hidden}} is-hidden-course{{/hidden}}">
                    <span class="mx-tile" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
                    {{#hasmenu}}
                    <div class="mx-menu dropdown">
                        <button type="button" class="mx-kebab" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false" aria-label="{{actionslabel}}">
                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            {{#menu}}<a class="dropdown-item" href="{{url}}">{{label}}</a>{{/menu}}
                        </div>
                    </div>
                    {{/hasmenu}}
                    <div class="mx-course-text">
                        <h3 class="mx-course-title">{{name}}</h3>
                        {{#showcategories}}<div class="mx-course-cat">{{category}}</div>{{/showcategories}}
                    </div>
                    <div class="mx-course-progress">
                        {{#hasprogress}}
                        <div class="progress" role="progressbar" aria-label="{{progresslabel}}"
                             aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{progress}}%"></div>
                        </div>
                        <div class="mx-progress-text">
                            {{#complete}}<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>{{/complete}}
                            {{progresstext}}
                        </div>
                        {{/hasprogress}}
                        {{^hasprogress}}
                        <div class="mx-progress-none">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                        {{/hasprogress}}
                    </div>
                    <div class="mx-course-foot">
                        <a class="mx-open" href="{{url}}" aria-label="{{openlabel}}">
                            {{#str}}opencourse, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </li>
            {{/courses}}
        </ul>

        <div class="mx-empty" data-region="mx-nomatch" hidden>
            <i class="fa-solid fa-magnifying-glass mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}nocoursesmatch, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}nocoursesmatchhelp, theme_medonex{{/str}}</div>
            <button type="button" class="btn mx-btn-outline" data-action="mx-clear">{{#str}}clearfilters, theme_medonex{{/str}}</button>
        </div>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="mx-filters">
';
                $buffer .= $indent . '            <div class="mx-search">
';
                $buffer .= $indent . '                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
';
                $buffer .= $indent . '                <input type="search" class="form-control" data-region="mx-search"
';
                $buffer .= $indent . '                       placeholder="';
                $value = $context->find('str');
                $buffer .= $this->section0bce565881b5e97eef1474f8e09e137d($context, $indent, $value);
                $buffer .= '"
';
                $buffer .= $indent . '                       aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section0bce565881b5e97eef1474f8e09e137d($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '            </div>
';
                $value = $context->find('showcategories');
                $buffer .= $this->section45b490e8bba8f76e63a4c653167f4e76($context, $indent, $value);
                $buffer .= $indent . '            ';
                $value = $context->find('showcategories');
                if (empty($value)) {
                    
                    $buffer .= '<input type="hidden" data-region="mx-category" value="">';
                }
                $buffer .= '
';
                $buffer .= $indent . '            <select class="custom-select mx-select" data-region="mx-sort" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->sectionE8a114d290f04b88963b9d9fb872b465($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <option value="az">';
                $value = $context->find('str');
                $buffer .= $this->sectionEba0b715b831eb399a66d100f274085a($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '                <option value="za">';
                $value = $context->find('str');
                $buffer .= $this->section22ca30fb0599343ea7429e7cd2db24ef($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '                <option value="progress">';
                $value = $context->find('str');
                $buffer .= $this->section727b4ada572f36840f4dfe27b48e86ca($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '            </select>
';
                $buffer .= $indent . '            <div class="mx-viewtoggle" role="group" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section6553608542b74d45baf2a877717c09f5($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <button type="button" class="mx-viewbtn is-active" data-view="card" aria-pressed="true"
';
                $buffer .= $indent . '                        title="';
                $value = $context->find('str');
                $buffer .= $this->section71df7707b316a57a7c6fad252b93520f($context, $indent, $value);
                $buffer .= '" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section71df7707b316a57a7c6fad252b93520f($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></button>
';
                $buffer .= $indent . '                <button type="button" class="mx-viewbtn" data-view="list" aria-pressed="false"
';
                $buffer .= $indent . '                        title="';
                $value = $context->find('str');
                $buffer .= $this->section42fd78db611fbdfa22199359c74b64be($context, $indent, $value);
                $buffer .= '" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section42fd78db611fbdfa22199359c74b64be($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    <i class="fa-solid fa-list" aria-hidden="true"></i></button>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <ul class="mx-courses" data-region="mx-courses">
';
                $value = $context->find('courses');
                $buffer .= $this->section027a0997ac63e3818ea97c57269d28ad($context, $indent, $value);
                $buffer .= $indent . '        </ul>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <div class="mx-empty" data-region="mx-nomatch" hidden>
';
                $buffer .= $indent . '            <i class="fa-solid fa-magnifying-glass mx-empty-icon" aria-hidden="true"></i>
';
                $buffer .= $indent . '            <div class="mx-empty-title">';
                $value = $context->find('str');
                $buffer .= $this->sectionC10f7b86c9834870045e2bbdb5953913($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            <div class="mx-empty-sub">';
                $value = $context->find('str');
                $buffer .= $this->section43f70d7862c6f307c95bc1e09847e27a($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            <button type="button" class="btn mx-btn-outline" data-action="mx-clear">';
                $value = $context->find('str');
                $buffer .= $this->section13c554811b07bb26e0c3c1f227b8bd1d($context, $indent, $value);
                $buffer .= '</button>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section62ec25278faa8f2ee13c4796afd6b012(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'nocourseshelp, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'nocourseshelp, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section60c4d6da1e440687598a37e07ba444be(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{! ===== Course Overview ===== }}
    <section class="mx-section mx-overview" aria-labelledby="mx-co-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-co-{{uniqid}}">{{#str}}courseoverview, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub" data-region="mx-count">{{counttext}}</div>
            </div>
            {{#canmanage}}
            <div class="mx-section-actions">
                <a class="btn mx-btn-outline" href="{{manageurl}}">{{#str}}managecourses, theme_medonex{{/str}}</a>
                {{#cancreate}}
                <a class="btn btn-primary" href="{{createurl}}"><i class="fa-solid fa-plus" aria-hidden="true"></i> {{#str}}createcourse, theme_medonex{{/str}}</a>
                {{/cancreate}}
            </div>
            {{/canmanage}}
        </div>

        {{#hascourses}}
        <div class="mx-filters">
            <div class="mx-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" class="form-control" data-region="mx-search"
                       placeholder="{{#str}}searchcourses, theme_medonex{{/str}}"
                       aria-label="{{#str}}searchcourses, theme_medonex{{/str}}">
            </div>
{{#showcategories}}
            <select class="custom-select mx-select" data-region="mx-category" aria-label="{{#str}}category, theme_medonex{{/str}}">
                <option value="">{{#str}}allcategories, theme_medonex{{/str}}</option>
                {{#categories}}<option value="{{id}}">{{name}}</option>{{/categories}}
            </select>
            {{/showcategories}}
            {{^showcategories}}<input type="hidden" data-region="mx-category" value="">{{/showcategories}}
            <select class="custom-select mx-select" data-region="mx-sort" aria-label="{{#str}}sortcourses, theme_medonex{{/str}}">
                <option value="az">{{#str}}sortnameaz, theme_medonex{{/str}}</option>
                <option value="za">{{#str}}sortnameza, theme_medonex{{/str}}</option>
                <option value="progress">{{#str}}sortprogress, theme_medonex{{/str}}</option>
            </select>
            <div class="mx-viewtoggle" role="group" aria-label="{{#str}}courselayout, theme_medonex{{/str}}">
                <button type="button" class="mx-viewbtn is-active" data-view="card" aria-pressed="true"
                        title="{{#str}}cardview, theme_medonex{{/str}}" aria-label="{{#str}}cardview, theme_medonex{{/str}}">
                    <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></button>
                <button type="button" class="mx-viewbtn" data-view="list" aria-pressed="false"
                        title="{{#str}}listview, theme_medonex{{/str}}" aria-label="{{#str}}listview, theme_medonex{{/str}}">
                    <i class="fa-solid fa-list" aria-hidden="true"></i></button>
            </div>
        </div>

        <ul class="mx-courses" data-region="mx-courses">
            {{#courses}}
            <li class="mx-course-item" data-name="{{searchname}}" data-category="{{categoryid}}"
                data-progress="{{progress}}" data-sortname="{{name}}">
                <article class="mx-course{{#hidden}} is-hidden-course{{/hidden}}">
                    <span class="mx-tile" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
                    {{#hasmenu}}
                    <div class="mx-menu dropdown">
                        <button type="button" class="mx-kebab" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false" aria-label="{{actionslabel}}">
                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            {{#menu}}<a class="dropdown-item" href="{{url}}">{{label}}</a>{{/menu}}
                        </div>
                    </div>
                    {{/hasmenu}}
                    <div class="mx-course-text">
                        <h3 class="mx-course-title">{{name}}</h3>
                        {{#showcategories}}<div class="mx-course-cat">{{category}}</div>{{/showcategories}}
                    </div>
                    <div class="mx-course-progress">
                        {{#hasprogress}}
                        <div class="progress" role="progressbar" aria-label="{{progresslabel}}"
                             aria-valuenow="{{progress}}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{progress}}%"></div>
                        </div>
                        <div class="mx-progress-text">
                            {{#complete}}<i class="fa-regular fa-circle-check mx-done" aria-hidden="true"></i>{{/complete}}
                            {{progresstext}}
                        </div>
                        {{/hasprogress}}
                        {{^hasprogress}}
                        <div class="mx-progress-none">{{#str}}progressnottracked, theme_medonex{{/str}}</div>
                        {{/hasprogress}}
                    </div>
                    <div class="mx-course-foot">
                        <a class="mx-open" href="{{url}}" aria-label="{{openlabel}}">
                            {{#str}}opencourse, theme_medonex{{/str}} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </li>
            {{/courses}}
        </ul>

        <div class="mx-empty" data-region="mx-nomatch" hidden>
            <i class="fa-solid fa-magnifying-glass mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}nocoursesmatch, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}nocoursesmatchhelp, theme_medonex{{/str}}</div>
            <button type="button" class="btn mx-btn-outline" data-action="mx-clear">{{#str}}clearfilters, theme_medonex{{/str}}</button>
        </div>
        {{/hascourses}}
        {{^hascourses}}
        <div class="mx-empty">
            <i class="fa-solid fa-book-open mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}nocourses, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}nocourseshelp, theme_medonex{{/str}}</div>
        </div>
        {{/hascourses}}
    </section>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <section class="mx-section mx-overview" aria-labelledby="mx-co-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-co-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->section91ef901ec1a279ddd340dfdf406b4038($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub" data-region="mx-count">';
                $value = $this->resolveValue($context->find('counttext'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $value = $context->find('canmanage');
                $buffer .= $this->section0fef4029c05429ce3b98be712a2ee533($context, $indent, $value);
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '
';
                $value = $context->find('hascourses');
                $buffer .= $this->sectionD05b15baa4470bc4a5a61b964b3f511b($context, $indent, $value);
                $value = $context->find('hascourses');
                if (empty($value)) {
                    
                    $buffer .= $indent . '        <div class="mx-empty">
';
                    $buffer .= $indent . '            <i class="fa-solid fa-book-open mx-empty-icon" aria-hidden="true"></i>
';
                    $buffer .= $indent . '            <div class="mx-empty-title">';
                    $value = $context->find('str');
                    $buffer .= $this->section64a11a292d8a70e8578a4771a5985e9f($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '            <div class="mx-empty-sub">';
                    $value = $context->find('str');
                    $buffer .= $this->section62ec25278faa8f2ee13c4796afd6b012($context, $indent, $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '        </div>
';
                }
                $buffer .= $indent . '    </section>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD7022fde47fdd53a916c3a1d69787172(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'upcomingactivities, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'upcomingactivities, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section55e14f6f590424e185a874fb47f53ea4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'upcomingsub, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'upcomingsub, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7272fe035cd0f85f3542d69d55b49fdc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'daterange, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'daterange, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEc5feb6aff3ddcc4934b28be31d3deca(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'next7days, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'next7days, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2ef9e31966a9282e96fff2cb0bda3884(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'next30days, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'next30days, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE9a161552791d789846eb11c387e73b7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'next3months, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'next3months, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3b24a4c525fb9526dad9843fa4ddc107(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '<a class="mx-act-title" href="{{url}}">{{name}}</a>';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '<a class="mx-act-title" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</a>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section35043eced743e297e38068bbaf80042b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' is-urgent';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' is-urgent';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBe3f3abb012edc2ab1a2316a375f3d72(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <li class="mx-act" data-days="{{days}}">
                <span class="mx-tile mx-tile-sm" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
                <div class="mx-act-text">
                    {{#url}}<a class="mx-act-title" href="{{url}}">{{name}}</a>{{/url}}
                    {{^url}}<span class="mx-act-title">{{name}}</span>{{/url}}
                    <div class="mx-act-meta">{{meta}}</div>
                </div>
                <div class="mx-act-when">
                    <div class="mx-when{{#urgent}} is-urgent{{/urgent}}">{{when}}</div>
                    <div class="mx-act-time">{{time}}</div>
                </div>
            </li>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <li class="mx-act" data-days="';
                $value = $this->resolveValue($context->find('days'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                <span class="mx-tile mx-tile-sm" aria-hidden="true"><i class="fa-solid ';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"></i></span>
';
                $buffer .= $indent . '                <div class="mx-act-text">
';
                $buffer .= $indent . '                    ';
                $value = $context->find('url');
                $buffer .= $this->section3b24a4c525fb9526dad9843fa4ddc107($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                    ';
                $value = $context->find('url');
                if (empty($value)) {
                    
                    $buffer .= '<span class="mx-act-title">';
                    $value = $this->resolveValue($context->find('name'), $context);
                    $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                    $buffer .= '</span>';
                }
                $buffer .= '
';
                $buffer .= $indent . '                    <div class="mx-act-meta">';
                $value = $this->resolveValue($context->find('meta'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '                <div class="mx-act-when">
';
                $buffer .= $indent . '                    <div class="mx-when';
                $value = $context->find('urgent');
                $buffer .= $this->section35043eced743e297e38068bbaf80042b($context, $indent, $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('when'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                    <div class="mx-act-time">';
                $value = $this->resolveValue($context->find('time'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '            </li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9a7fc588e5e2ac7453379d33a752316e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'hidden';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'hidden';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8f0fff2892b23ff210db3fdb6de035b9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noactivities, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noactivities, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8d847bbc907e4537d19dd1de842d7904(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'noactivitieshelp, theme_medonex';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'noactivitieshelp, theme_medonex';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2abfeaa891614ca1aa7d7f9c9d3d6ef1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{! ===== Upcoming Activities ===== }}
    <section class="mx-section" aria-labelledby="mx-ua-{{uniqid}}">
        <div class="mx-section-head">
            <div>
                <h2 class="mx-section-title" id="mx-ua-{{uniqid}}">{{#str}}upcomingactivities, theme_medonex{{/str}}</h2>
                <div class="mx-section-sub">{{#str}}upcomingsub, theme_medonex{{/str}}</div>
            </div>
            <select class="custom-select mx-select mx-range" data-region="mx-range" aria-label="{{#str}}daterange, theme_medonex{{/str}}">
                <option value="7">{{#str}}next7days, theme_medonex{{/str}}</option>
                <option value="30" selected>{{#str}}next30days, theme_medonex{{/str}}</option>
                <option value="90">{{#str}}next3months, theme_medonex{{/str}}</option>
            </select>
        </div>

        <ul class="mx-activities" data-region="mx-activities">
            {{#activities}}
            <li class="mx-act" data-days="{{days}}">
                <span class="mx-tile mx-tile-sm" aria-hidden="true"><i class="fa-solid {{icon}}"></i></span>
                <div class="mx-act-text">
                    {{#url}}<a class="mx-act-title" href="{{url}}">{{name}}</a>{{/url}}
                    {{^url}}<span class="mx-act-title">{{name}}</span>{{/url}}
                    <div class="mx-act-meta">{{meta}}</div>
                </div>
                <div class="mx-act-when">
                    <div class="mx-when{{#urgent}} is-urgent{{/urgent}}">{{when}}</div>
                    <div class="mx-act-time">{{time}}</div>
                </div>
            </li>
            {{/activities}}
        </ul>
        <div class="mx-empty" data-region="mx-noact" {{#hasactivities}}hidden{{/hasactivities}}>
            <i class="fa-regular fa-calendar-check mx-empty-icon" aria-hidden="true"></i>
            <div class="mx-empty-title">{{#str}}noactivities, theme_medonex{{/str}}</div>
            <div class="mx-empty-sub">{{#str}}noactivitieshelp, theme_medonex{{/str}}</div>
        </div>
    </section>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <section class="mx-section" aria-labelledby="mx-ua-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '        <div class="mx-section-head">
';
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h2 class="mx-section-title" id="mx-ua-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $context->find('str');
                $buffer .= $this->sectionD7022fde47fdd53a916c3a1d69787172($context, $indent, $value);
                $buffer .= '</h2>
';
                $buffer .= $indent . '                <div class="mx-section-sub">';
                $value = $context->find('str');
                $buffer .= $this->section55e14f6f590424e185a874fb47f53ea4($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '            <select class="custom-select mx-select mx-range" data-region="mx-range" aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section7272fe035cd0f85f3542d69d55b49fdc($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <option value="7">';
                $value = $context->find('str');
                $buffer .= $this->sectionEc5feb6aff3ddcc4934b28be31d3deca($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '                <option value="30" selected>';
                $value = $context->find('str');
                $buffer .= $this->section2ef9e31966a9282e96fff2cb0bda3884($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '                <option value="90">';
                $value = $context->find('str');
                $buffer .= $this->sectionE9a161552791d789846eb11c387e73b7($context, $indent, $value);
                $buffer .= '</option>
';
                $buffer .= $indent . '            </select>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        <ul class="mx-activities" data-region="mx-activities">
';
                $value = $context->find('activities');
                $buffer .= $this->sectionBe3f3abb012edc2ab1a2316a375f3d72($context, $indent, $value);
                $buffer .= $indent . '        </ul>
';
                $buffer .= $indent . '        <div class="mx-empty" data-region="mx-noact" ';
                $value = $context->find('hasactivities');
                $buffer .= $this->section9a7fc588e5e2ac7453379d33a752316e($context, $indent, $value);
                $buffer .= '>
';
                $buffer .= $indent . '            <i class="fa-regular fa-calendar-check mx-empty-icon" aria-hidden="true"></i>
';
                $buffer .= $indent . '            <div class="mx-empty-title">';
                $value = $context->find('str');
                $buffer .= $this->section8f0fff2892b23ff210db3fdb6de035b9($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            <div class="mx-empty-sub">';
                $value = $context->find('str');
                $buffer .= $this->section8d847bbc907e4537d19dd1de842d7904($context, $indent, $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '        </div>
';
                $buffer .= $indent . '    </section>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAb3dfd8d5585f50d27f2010c5a86fcf9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
(function() {
    var root = document.getElementById(\'mx-home-{{uniqid}}\');
    if (!root) {
        return;
    }
    var q = function(r) { return root.querySelector(\'[data-region="\' + r + \'"]\'); };
    var list = q(\'mx-courses\');
    var search = q(\'mx-search\');
    var cat = q(\'mx-category\');
    var sort = q(\'mx-sort\');
    var count = q(\'mx-count\');
    var nomatch = q(\'mx-nomatch\');
    var viewBtns = root.querySelectorAll(\'.mx-viewbtn\');
    var KEY = \'theme_medonex_view\';

    function applyCourses() {
        if (!list) {
            return;
        }
        var items = Array.prototype.slice.call(list.children);
        var term = (search.value || \'\').trim().toLowerCase();
        var c = cat.value;
        var shown = 0;
        items.forEach(function(li) {
            var ok = (!term || li.dataset.name.indexOf(term) !== -1) && (!c || li.dataset.category === c);
            li.hidden = !ok;
            if (ok) {
                shown++;
            }
        });
        var s = sort.value;
        items.sort(function(a, b) {
            if (s === \'progress\') {
                return (+b.dataset.progress) - (+a.dataset.progress) ||
                    a.dataset.sortname.localeCompare(b.dataset.sortname);
            }
            var r = a.dataset.sortname.localeCompare(b.dataset.sortname);
            return s === \'za\' ? -r : r;
        }).forEach(function(li) { list.appendChild(li); });

        var total = items.length;
        count.textContent = shown === total ? root.dataset.strCount
            : root.dataset.strOf.replace(\'{x}\', shown).replace(\'{n}\', total);
        nomatch.hidden = shown !== 0;
        list.hidden = shown === 0;
    }

    function setView(view) {
        if (!list) {
            return;
        }
        list.classList.toggle(\'is-list\', view === \'list\');
        viewBtns.forEach(function(b) {
            var on = b.dataset.view === view;
            b.classList.toggle(\'is-active\', on);
            b.setAttribute(\'aria-pressed\', on ? \'true\' : \'false\');
        });
        try { window.localStorage.setItem(KEY, view); } catch (e) { /* ignore */ }
    }

    if (list) {
        search.addEventListener(\'input\', applyCourses);
        cat.addEventListener(\'change\', applyCourses);
        sort.addEventListener(\'change\', applyCourses);
        viewBtns.forEach(function(b) {
            b.addEventListener(\'click\', function() { setView(b.dataset.view); });
        });
        root.querySelector(\'[data-action="mx-clear"]\').addEventListener(\'click\', function() {
            search.value = \'\';
            cat.value = \'\';
            applyCourses();
            search.focus();
        });
        var saved = null;
        try { saved = window.localStorage.getItem(KEY); } catch (e) { /* ignore */ }
        setView(saved === \'list\' ? \'list\' : \'card\');
        applyCourses();
    }

    // Upcoming activities: filter by the chosen date range.
    var range = q(\'mx-range\');
    var acts = q(\'mx-activities\');
    var noact = q(\'mx-noact\');
    function applyRange() {
        var max = +range.value;
        var shown = 0;
        Array.prototype.forEach.call(acts.children, function(li) {
            var ok = (+li.dataset.days) <= max;
            li.hidden = !ok;
            if (ok) {
                shown++;
            }
        });
        noact.hidden = shown !== 0;
        acts.hidden = shown === 0;
    }
    if (range && acts) {
        range.addEventListener(\'change\', applyRange);
        applyRange();
    }
})();
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '(function() {
';
                $buffer .= $indent . '    var root = document.getElementById(\'mx-home-';
                $value = $this->resolveValue($context->find('uniqid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '\');
';
                $buffer .= $indent . '    if (!root) {
';
                $buffer .= $indent . '        return;
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '    var q = function(r) { return root.querySelector(\'[data-region="\' + r + \'"]\'); };
';
                $buffer .= $indent . '    var list = q(\'mx-courses\');
';
                $buffer .= $indent . '    var search = q(\'mx-search\');
';
                $buffer .= $indent . '    var cat = q(\'mx-category\');
';
                $buffer .= $indent . '    var sort = q(\'mx-sort\');
';
                $buffer .= $indent . '    var count = q(\'mx-count\');
';
                $buffer .= $indent . '    var nomatch = q(\'mx-nomatch\');
';
                $buffer .= $indent . '    var viewBtns = root.querySelectorAll(\'.mx-viewbtn\');
';
                $buffer .= $indent . '    var KEY = \'theme_medonex_view\';
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    function applyCourses() {
';
                $buffer .= $indent . '        if (!list) {
';
                $buffer .= $indent . '            return;
';
                $buffer .= $indent . '        }
';
                $buffer .= $indent . '        var items = Array.prototype.slice.call(list.children);
';
                $buffer .= $indent . '        var term = (search.value || \'\').trim().toLowerCase();
';
                $buffer .= $indent . '        var c = cat.value;
';
                $buffer .= $indent . '        var shown = 0;
';
                $buffer .= $indent . '        items.forEach(function(li) {
';
                $buffer .= $indent . '            var ok = (!term || li.dataset.name.indexOf(term) !== -1) && (!c || li.dataset.category === c);
';
                $buffer .= $indent . '            li.hidden = !ok;
';
                $buffer .= $indent . '            if (ok) {
';
                $buffer .= $indent . '                shown++;
';
                $buffer .= $indent . '            }
';
                $buffer .= $indent . '        });
';
                $buffer .= $indent . '        var s = sort.value;
';
                $buffer .= $indent . '        items.sort(function(a, b) {
';
                $buffer .= $indent . '            if (s === \'progress\') {
';
                $buffer .= $indent . '                return (+b.dataset.progress) - (+a.dataset.progress) ||
';
                $buffer .= $indent . '                    a.dataset.sortname.localeCompare(b.dataset.sortname);
';
                $buffer .= $indent . '            }
';
                $buffer .= $indent . '            var r = a.dataset.sortname.localeCompare(b.dataset.sortname);
';
                $buffer .= $indent . '            return s === \'za\' ? -r : r;
';
                $buffer .= $indent . '        }).forEach(function(li) { list.appendChild(li); });
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        var total = items.length;
';
                $buffer .= $indent . '        count.textContent = shown === total ? root.dataset.strCount
';
                $buffer .= $indent . '            : root.dataset.strOf.replace(\'{x}\', shown).replace(\'{n}\', total);
';
                $buffer .= $indent . '        nomatch.hidden = shown !== 0;
';
                $buffer .= $indent . '        list.hidden = shown === 0;
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    function setView(view) {
';
                $buffer .= $indent . '        if (!list) {
';
                $buffer .= $indent . '            return;
';
                $buffer .= $indent . '        }
';
                $buffer .= $indent . '        list.classList.toggle(\'is-list\', view === \'list\');
';
                $buffer .= $indent . '        viewBtns.forEach(function(b) {
';
                $buffer .= $indent . '            var on = b.dataset.view === view;
';
                $buffer .= $indent . '            b.classList.toggle(\'is-active\', on);
';
                $buffer .= $indent . '            b.setAttribute(\'aria-pressed\', on ? \'true\' : \'false\');
';
                $buffer .= $indent . '        });
';
                $buffer .= $indent . '        try { window.localStorage.setItem(KEY, view); } catch (e) { /* ignore */ }
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    if (list) {
';
                $buffer .= $indent . '        search.addEventListener(\'input\', applyCourses);
';
                $buffer .= $indent . '        cat.addEventListener(\'change\', applyCourses);
';
                $buffer .= $indent . '        sort.addEventListener(\'change\', applyCourses);
';
                $buffer .= $indent . '        viewBtns.forEach(function(b) {
';
                $buffer .= $indent . '            b.addEventListener(\'click\', function() { setView(b.dataset.view); });
';
                $buffer .= $indent . '        });
';
                $buffer .= $indent . '        root.querySelector(\'[data-action="mx-clear"]\').addEventListener(\'click\', function() {
';
                $buffer .= $indent . '            search.value = \'\';
';
                $buffer .= $indent . '            cat.value = \'\';
';
                $buffer .= $indent . '            applyCourses();
';
                $buffer .= $indent . '            search.focus();
';
                $buffer .= $indent . '        });
';
                $buffer .= $indent . '        var saved = null;
';
                $buffer .= $indent . '        try { saved = window.localStorage.getItem(KEY); } catch (e) { /* ignore */ }
';
                $buffer .= $indent . '        setView(saved === \'list\' ? \'list\' : \'card\');
';
                $buffer .= $indent . '        applyCourses();
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '    // Upcoming activities: filter by the chosen date range.
';
                $buffer .= $indent . '    var range = q(\'mx-range\');
';
                $buffer .= $indent . '    var acts = q(\'mx-activities\');
';
                $buffer .= $indent . '    var noact = q(\'mx-noact\');
';
                $buffer .= $indent . '    function applyRange() {
';
                $buffer .= $indent . '        var max = +range.value;
';
                $buffer .= $indent . '        var shown = 0;
';
                $buffer .= $indent . '        Array.prototype.forEach.call(acts.children, function(li) {
';
                $buffer .= $indent . '            var ok = (+li.dataset.days) <= max;
';
                $buffer .= $indent . '            li.hidden = !ok;
';
                $buffer .= $indent . '            if (ok) {
';
                $buffer .= $indent . '                shown++;
';
                $buffer .= $indent . '            }
';
                $buffer .= $indent . '        });
';
                $buffer .= $indent . '        noact.hidden = shown !== 0;
';
                $buffer .= $indent . '        acts.hidden = shown === 0;
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '    if (range && acts) {
';
                $buffer .= $indent . '        range.addEventListener(\'change\', applyRange);
';
                $buffer .= $indent . '        applyRange();
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '})();
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
