基本结构
---
> 一个基本的 `docker-compose.yml` 文件包含几个顶级键：
>> * `version`: 指定 `docker-compose` 文件的版本。
>> * `services`: 定义你的应用由哪些服务（即容器）组成。
>> * `networks`: 定义服务间通信的网络（可选）。
>> * `volumes`: 定义持久化数据存储卷（可选）。
>> * `configs/secret`: 管理敏感信息（可选）。

关键元素解析
---
> 1. `version`: 指定使用的 `Compose` 文件版本，对于不同版本，某些特性可能有所不同。
> 2. `services`: 每个服务代表一个独立的容器，包括以下配置：
>> * `image`: 指定服务对应的 Docker 镜像。
>> * `build`: 如果需要构建镜像，则提供构建上下文和可选 Dockerfile 路径。
>> * `ports`: 指定端口映射，可以将宿主机端口映射到容器端口。
>> * `volumes`: 数据卷指定，允许在主机和容器之间共享文件和目录。
>> * `depends_on`: 定义服务依赖关系，即启动顺序。
>> * `environment`: 定义容器内的环境变量。
>> * `restart`: 自动重启策略，类似于 `no` `always` `on-failure` `unless-stopped`
>> * `networks`: 指定服务连接的网络。
> 3. `volumes`: 用于定义数据卷，用以保证数据持久化，即容器停止或重启后数据仍然存在。
> 4. `networks`: 定义不同服务间如何相互通信，网络类型可以是 bridge, overlay 等。

使用 Docker Compose
---
> 1. 启动服务: 在 `docker-compose.yml` 文件所在目录，使用以下命令启动所有定义的服务：
>> `docker-compose up`
> 2. 后台运行: 通过 `-d` 选项可以让 Compose 在后台运行：
>> `docker-compose up -d`
> 3. 停止服务: 停止运行的容器和删除它们：
>> `docker-compose down`

4. 其他有用的命令:
> * **查看日志**: `docker-compose logs`
> * **构建或重建服务**: `docker-compose build`
> * **列出所有服务**: `docker-compose ps`

示例与解析
---
![替代文本](https://yd.tengzhihh.com/image/8fb7063f56d3bccceae817c9dd6030f5-934x1606.png "图片标题")